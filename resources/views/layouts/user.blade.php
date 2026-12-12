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
    </style>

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

    {{-- ===================== SCRIPT ===================== --}}
    <script>
        function openSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (!sidebar || !overlay) return;
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (!sidebar || !overlay) return;
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
        }

        function initSidebar() {
            const overlay = document.getElementById('sidebarOverlay');
            if (overlay) overlay.onclick = closeSidebar;

            if (window._sidebarResize) {
                window.removeEventListener('resize', window._sidebarResize);
            }
            window._sidebarResize = () => {
                if (window.innerWidth >= 1024) closeSidebar();
            };
            window.addEventListener('resize', window._sidebarResize);
        }

        // ---- Toggle bulanan/tahunan (delegation, aman setelah wire:navigate) ----
        document.addEventListener('click', (e) => {
            const toggle = e.target.closest('.periodToggle');
            if (!toggle) return;

            document.querySelectorAll('.periodToggle').forEach(t => {
                t.classList.remove('bg-brand-500', 'text-white', 'shadow-sm');
                t.classList.add('text-muted');
            });
            toggle.classList.remove('text-muted');
            toggle.classList.add('bg-brand-500', 'text-white', 'shadow-sm');
        });

        document.addEventListener('livewire:navigated', initSidebar);
        document.addEventListener('DOMContentLoaded', initSidebar);
    </script>


<script>
    document.addEventListener('livewire:init', () => {

        let objectUrls = [];

        document.addEventListener('change', function (event) {

            if (event.target.id !== 'product-images') return;

            const preview = document.getElementById('image-preview');

            if (!preview) return;

            objectUrls.forEach(url => URL.revokeObjectURL(url));
            objectUrls = [];

            preview.innerHTML = '';

            Array.from(event.target.files).forEach(file => {

                if (!file.type.startsWith('image/')) return;

                const url = URL.createObjectURL(file);
                objectUrls.push(url);

                const wrapper = document.createElement('div');
                wrapper.className =
                    'overflow-hidden rounded-xl border border-line';

                const img = document.createElement('img');
                img.src = url;
                img.alt = 'Preview foto baru';
                img.className = 'h-28 w-full object-cover';

                wrapper.appendChild(img);
                preview.appendChild(wrapper);
            });
        });

    });
</script>


</body>
</html>
