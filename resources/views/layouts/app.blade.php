<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
        <header class="fixed top-0 w-full z-50 bg-surface/90 backdrop-blur-md shadow-sm hidden md:block">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
        @endisset

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>
    <!-- FOOTER -->
            <footer class="mt-auto
                           border-t border-orange-100/70
                           bg-white/70
                           backdrop-blur-xl">

                <div class="max-w-7xl mx-auto
                            px-4 sm:px-6 lg:px-8
                            py-6">

                    <div class="flex flex-col
                                sm:flex-row
                                items-center
                                justify-between
                                gap-3
                                text-sm">

                        <div class="flex items-center gap-2">

                            <span class="text-orange-500 text-lg">
                                ♡
                            </span>

                            <span class="font-semibold text-orange-600">
                                ManiPedi Bliss
                            </span>

                        </div>

                        <p class="text-gray-400 text-center">
                            © {{ date('Y') }} ManiPedi Bliss.
                            Semua hak dilindungi.
                        </p>

                    </div>

                </div>

            </footer>
</body>

</html>