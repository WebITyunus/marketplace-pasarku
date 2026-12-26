<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

// Dashboard Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
Route::livewire('/dashboard', 'pages::admin.index')->name('dashboard');
Route::livewire('/manajemen-toko', 'pages::admin.manajemen-toko')->name('manajemen-toko');
Route::livewire('/list-pengguna', 'pages::admin.list-pengguna')->name('list-pengguna');
Route::livewire('/list-produk', 'pages::admin.list-produk')->name('list-produk');
Route::livewire('/list-kategori', 'pages::admin.list-kategori')->name('list-kategori');
Route::livewire('/sub-kategori/{sub}', 'pages::admin.sub-kategori')->name('sub-kategori');
Route::livewire('/list-merek', 'pages::admin.list-merek')->name('list-merek');
Route::livewire('/paket-langganan', 'pages::admin.paket-langganan')->name('paket-langganan');
Route::livewire('/pembayaran', 'pages::admin.pembayaran')->name('pembayaran');
Route::livewire('/statistik', 'pages::admin.statistik')->name('statistik');
Route::livewire('/laporan', 'pages::admin.laporan')->name('laporan');
Route::livewire('/activity-loq', 'pages::admin.activity-loq')->name('activity-loq');
Route::livewire('/pengaturan-aplikasi', 'pages::admin.pengaturan-aplikasi')->name('pengaturan-aplikasi');
// Route::livewire('/list-pesanan','pages::admin.list-pesanan')->name('list-pesanan');
});

// Dashboard User
Route::middleware(['auth'])->group(function () {
Route::livewire('/dartar-sebagai-penjual', 'pages::home.daftar-sebagai-penjual')->name('daftar-sebagai-penjual');
Route::livewire('/dashboard-seller', 'pages::user.dashboard-seller')->name('dashboard-seller');
Route::livewire('/toko-saya','pages::user.toko-saya')->name('toko-saya');
Route::livewire('/listing-barang','pages::user.listing-barang')->name('listing-barang');
Route::livewire('/kategori','pages::user.kategori')->name('kategori');
Route::livewire('/brands','pages::user.merek')->name('brands');
Route::livewire('/paket-langganan-seller', 'pages::user.paket-langganan')->name('paket-langganan-seller');
Route::livewire('/detail-paket-langganan-seller/{planId}', 'pages::user.detail-paket-langganan')->name('detail-paket-langganan-seller');
Route::livewire('/penjualan','pages::user.sales')->name('penjualan');
});

// halaman Umum
Route::livewire('/home', 'pages::home.index')->name('home');
Route::livewire('/detail-barang/{slug}', 'pages::home.detail')->name('detail-barang');
Route::livewire('/halaman-toko/{slug}', 'pages::home.toko')->name('halaman-toko');

