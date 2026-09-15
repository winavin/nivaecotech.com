<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $title ?? 'Niva Ecotech - Sustainable Excellence')</title>
    <meta name="description" content="@yield('description', $description ?? 'Empowering Your Future with Sustainable Excellence')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <x-favicon />
    <meta name="theme-color" content="#0E2623">

    <!-- Global Preload for Key Brand Assets -->
    <link rel="preload" as="image" href="{{ asset('images/Logo.svg') }}">
    <link rel="preload" as="image" href="{{ asset('images/iso-9001-2015.svg') }}">

    <!-- Page-Specific Preload Directives -->
    @stack('preload')

    <!-- Preload Engine: Universal Background Image Preloader -->
    <script>
        (function() {
            var commonPreload = [
                "{{ asset('images/Logo.svg') }}",
                "{{ asset('images/iso-9001-2015.svg') }}",
                "{{ asset('images/iso-certificate.jpg') }}"
            ];
            commonPreload.forEach(function(src) {
                var img = new Image();
                img.decoding = 'async';
                img.src = src;
            });

            function preloadDocumentImages() {
                var imgs = document.querySelectorAll('img[src]');
                imgs.forEach(function(el) {
                    if (el.src && !el.dataset.preloaded) {
                        el.dataset.preloaded = 'true';
                        var p = new Image();
                        p.decoding = 'async';
                        p.src = el.src;
                    }
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', preloadDocumentImages);
            } else {
                preloadDocumentImages();
            }
            document.addEventListener('livewire:navigated', preloadDocumentImages);
        })();
    </script>

    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="guest-theme antialiased">

    <!-- Navigation Bar -->
    <x-guest.navbar />

    <!-- Page Content -->
    @yield('content')
    {{ $slot ?? '' }}

    <!-- Footer -->
    <x-guest.footer />

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    once: true,
                    offset: 100,
                    duration: 800,
                    easing: 'ease-out'
                });
            }
        });
        document.addEventListener('livewire:navigated', () => {
            if (typeof AOS !== 'undefined') {
                AOS.refresh();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
