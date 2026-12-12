<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard Admin — Pasarku' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased">
    {{-- It is quality rather than quantity that matters. - Lucius Annaeus Seneca --}}
    {{ $slot }}

    @livewireScripts
    @stack('scripts')

    <script>
    // ---- fungsi self-contained, selalu ambil DOM terbaru ----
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

    // ---- (re)bind setiap kali halaman selesai navigate ----
    function initSidebar() {
        const overlay = document.getElementById('sidebarOverlay');
        if (overlay) overlay.onclick = closeSidebar;

        // hindari listener resize numpuk
        if (window._sidebarResize) {
            window.removeEventListener('resize', window._sidebarResize);
        }
        window._sidebarResize = () => {
            if (window.innerWidth >= 1024) closeSidebar();
        };
        window.addEventListener('resize', window._sidebarResize);
    }

    document.addEventListener('livewire:navigated', initSidebar);
    document.addEventListener('DOMContentLoaded', initSidebar);
</script>

</body>
</html>
