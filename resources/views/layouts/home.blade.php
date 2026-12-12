<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jelajahi Produk — Pasarku</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> --}}
{{--
    <style type="text/tailwindcss">
        @theme {
            --font-sans: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;

            --color-brand-50:  #FFF3EC;
            --color-brand-100: #FFE4D3;
            --color-brand-400: #FF9A5C;
            --color-brand-500: #FF6B35;
            --color-brand-600: #E85A28;

            --color-ink-900: #14142B;
            --color-ink-800: #1F1F3A;
            --color-ink-700: #2A2A48;

            --color-cream:  #FFF9F5;
            --color-line:   #F0E6DE;
            --color-muted:  #6B6B80;
            --color-mint:   #16C79A;
        }

        @layer base {
            body { @apply bg-cream text-ink-900; }
        }
    </style> --}}
    @stack('style')
    @livewireStyles
</head>
<body class="font-sans antialiased">
    {{-- An unexamined life is not worth living. - Socrates --}}
    {{ $slot ?? '' }}

    @livewireScripts
<flux:toast />

@if (session()->has('success'))
    <script>
        document.addEventListener('livewire:init', () => {
            Flux.toast({
                heading: 'Berhasil!',
                text: @js(session('success')),
                variant: 'success',
            });
        });
    </script>
@endif

@stack('scripts')

</body>
</html>
