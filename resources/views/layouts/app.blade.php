<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Ctrl+Z') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <script>
            // Immediately check navigation type and handle back/forward
            (function() {
                var loginUrl = '{{ route("login") }}';
                var authCheckUrl = '{{ route("auth.check") }}';
                var isBackForward = false;
                
                try {
                    var entries = performance.getEntriesByType('navigation');
                    if (entries.length > 0 && entries[0].type === 'back_forward') {
                        isBackForward = true;
                    }
                } catch(e) {}
                
                if (isBackForward) {
                    // Redirect immediately for back/forward - let server handle auth
                    window.location.replace(loginUrl);
                }
            })();
        </script>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-brand-cream">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-brand-dark shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 text-brand-cream">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- Handle bfcache (when page is restored from memory) -->
        <script>
            window.addEventListener('pageshow', function(e) {
                if (e.persisted) {
                    // Page restored from bfcache - redirect to login
                    window.location.replace('{{ route("login") }}');
                }
            });
        </script>
    </body>
</html>
