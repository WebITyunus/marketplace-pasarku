<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

#[Signature('app:wilayah-sync')]
#[Description('Sinkronisasi seluruh data wilayah Indonesia')]
class WilayahSync extends Command
{
    public function handle(): int
    {
        set_time_limit(0);

        $url = rtrim(config('services.wilayah.base_url'), '/');

        try {
            // 1. Sinkronisasi provinsi
            $this->info('Mengambil data provinsi...');

            $response = Http::connectTimeout(30)
                ->timeout(120)
                ->retry(5, 2000)
                ->get($url . '/provinces.json');

            $response->throw();

            $provinces = $response->json('data');

            if (!is_array($provinces)) {
                throw new RuntimeException('Data provinsi tidak valid.');
            }

            $now = now();

            $rows = collect($provinces)->map(fn ($item) => [
                'name' => $item['name'],
                'code' => $item['code'],
                'created_at' => $now,
                'updated_at' => $now,
            ])->toArray();

            DB::table('provinces')->upsert(
                $rows,
                ['code'],
                ['name', 'updated_at']
            );

            $this->info('Provinsi selesai: ' . count($rows));

            // 2. Sinkronisasi kabupaten/kota
            $this->syncChildren(
                'provinces',
                'regencies',
                'province_id',
                'regencies'
            );

            // 3. Sinkronisasi kecamatan
            $this->syncChildren(
                'regencies',
                'districts',
                'regency_id',
                'districts'
            );

            // 4. Sinkronisasi desa/kelurahan
            $this->syncChildren(
                'districts',
                'villages',
                'district_id',
                'villages'
            );

            $this->newLine();
            $this->info('SEMUA DATA WILAYAH BERHASIL DISINKRONKAN!');

            $this->table(
                ['Tabel', 'Jumlah Data'],
                [
                    ['Provinces', DB::table('provinces')->count()],
                    ['Regencies', DB::table('regencies')->count()],
                    ['Districts', DB::table('districts')->count()],
                    ['Villages', DB::table('villages')->count()],
                ]
            );

            return self::SUCCESS;

        } catch (\Throwable $e) {
            $this->error('Sinkronisasi gagal: ' . $e->getMessage());

            return self::FAILURE;
        }
    }


private function syncChildren(
    string $parentTable,
    string $childTable,
    string $foreignKey,
    string $endpoint
): void {
    $baseUrl = rtrim(config('services.wilayah.base_url'), '/');

    $parents = DB::table($parentTable)
        ->select('id', 'code')
        ->get();

    $this->newLine();
    $this->info("Mengambil data {$childTable}...");

    $total = 0;

    foreach ($parents->chunk(3) as $batch) {

        $rows = [];

        foreach ($batch as $parent) {

            $this->line(
                "Mengambil {$endpoint}: {$parent->code}"
            );

            $response = null;

            // Maksimal 5 kali percobaan
            for ($attempt = 1; $attempt <= 5; $attempt++) {

                try {
                    $response = Http::connectTimeout(30)
                        ->timeout(120)
                        ->get(
                            "{$baseUrl}/{$endpoint}/{$parent->code}.json"
                        );

                    if ($response->successful()) {
                        break;
                    }

                    $this->warn(
                        "HTTP {$response->status()}, percobaan {$attempt}/5"
                    );

                } catch (\Illuminate\Http\Client\ConnectionException $e) {

                    $this->warn(
                        "Koneksi gagal, percobaan {$attempt}/5"
                    );

                    $response = null;
                }

                if ($attempt < 5) {
                    sleep(3 * $attempt);
                }
            }

            if (!$response || !$response->successful()) {
                throw new RuntimeException(
                    "Gagal mengambil {$endpoint}, kode {$parent->code} setelah 5 percobaan."
                );
            }

            $data = $response->json('data');

            if (!is_array($data)) {
                throw new RuntimeException(
                    "Format data {$endpoint} tidak valid."
                );
            }

            foreach ($data as $item) {
                $rows[] = [
                    $foreignKey => $parent->id,
                    'name' => $item['name'],
                    'code' => $item['code'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // Simpan data maksimal 500 baris setiap query
        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table($childTable)->upsert(
                $chunk,
                ['code'],
                [$foreignKey, 'name', 'updated_at']
            );
        }

        $total += count($rows);

        $this->line(
            "{$childTable}: {$total} data diproses"
        );
    }

    $this->info("Selesai {$childTable}: {$total} data");
}

}
