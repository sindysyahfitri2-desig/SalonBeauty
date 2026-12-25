<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .guest-bg {
                position: relative;
                overflow: hidden;
                background: linear-gradient(160deg, #ff7b1c 0%, #ff9440 35%, #ffb35c 70%, #ffcf8a 100%);
            }

            .guest-bg::before,
            .guest-bg::after {
                content: "";
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.12);
                pointer-events: none;
            }

            .guest-bg::before {
                width: 380px;
                height: 380px;
                top: -140px;
                left: -100px;
            }

            .guest-bg::after {
                width: 260px;
                height: 260px;
                bottom: -100px;
                right: -60px;
            }

            .bg-icon {
                position: absolute;
                opacity: 0.85;
                filter: drop-shadow(0 4px 8px rgba(0,0,0,0.12));
                pointer-events: none;
            }

            .bg-icon-scissor {
                top: 12%;
                left: 10%;
                width: 42px;
                animation: floatRotate 5s ease-in-out infinite;
            }

            .bg-icon-comb {
                top: 22%;
                right: 12%;
                width: 36px;
                animation: floatUpDown 4s ease-in-out infinite;
            }

            .bg-icon-spray {
                bottom: 18%;
                left: 8%;
                width: 34px;
                animation: floatRotate 6s ease-in-out infinite reverse;
            }

            .bg-icon-mirror {
                bottom: 10%;
                right: 10%;
                width: 40px;
                animation: floatUpDown 5s ease-in-out infinite 0.5s;
            }

            .bg-icon-sparkle-1 {
                top: 40%;
                left: 20%;
                width: 20px;
                animation: sparkle 2.2s ease-in-out infinite;
            }

            .bg-icon-sparkle-2 {
                top: 15%;
                right: 30%;
                width: 16px;
                animation: sparkle 2.6s ease-in-out infinite 0.4s;
            }

            .bg-icon-sparkle-3 {
                bottom: 30%;
                right: 25%;
                width: 18px;
                animation: sparkle 2.4s ease-in-out infinite 0.8s;
            }

            @keyframes floatRotate {
                0%, 100% { transform: translateY(0) rotate(-8deg); }
                50% { transform: translateY(-16px) rotate(8deg); }
            }

            @keyframes floatUpDown {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-18px); }
            }

            @keyframes sparkle {
                0%, 100% { transform: scale(0.7); opacity: 0.35; }
                50% { transform: scale(1.15); opacity: 1; }
            }

            .form-panel {
                position: relative;
                z-index: 10;
                box-shadow: 0 20px 40px -12px rgba(0,0,0,0.25);
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="guest-bg min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">

            <!-- Dekorasi ikon salon melayang -->
            <svg class="bg-icon bg-icon-scissor" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.7">
                <circle cx="6" cy="6" r="3"/>
                <circle cx="6" cy="18" r="3"/>
                <line x1="20" y1="4" x2="8.12" y2="15.88"/>
                <line x1="14.47" y1="14.48" x2="20" y2="20"/>
                <line x1="8.12" y1="8.12" x2="12" y2="12"/>
            </svg>

            <svg class="bg-icon bg-icon-comb" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.7">
                <path d="M3 4h18v3H3z"/>
                <line x1="5" y1="7" x2="5" y2="20"/>
                <line x1="9" y1="7" x2="9" y2="20"/>
                <line x1="13" y1="7" x2="13" y2="20"/>
                <line x1="17" y1="7" x2="17" y2="20"/>
                <line x1="21" y1="7" x2="21" y2="20"/>
            </svg>

            <svg class="bg-icon bg-icon-spray" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.7">
                <path d="M9 2h4v3H9z"/>
                <path d="M8 5h6l1 4H7z"/>
                <rect x="6" y="9" width="10" height="12" rx="2"/>
                <line x1="4" y1="7" x2="1" y2="5"/>
                <line x1="4" y1="9" x2="1" y2="9"/>
            </svg>

            <svg class="bg-icon bg-icon-mirror" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.7">
                <circle cx="12" cy="10" r="7"/>
                <line x1="9" y1="21" x2="15" y2="21"/>
                <line x1="12" y1="17" x2="12" y2="21"/>
            </svg>

            <svg class="bg-icon bg-icon-sparkle-1" viewBox="0 0 24 24" fill="white">
                <path d="M12 2l1.5 6.5L20 10l-6.5 1.5L12 18l-1.5-6.5L4 10l6.5-1.5z"/>
            </svg>

            <svg class="bg-icon bg-icon-sparkle-2" viewBox="0 0 24 24" fill="white">
                <path d="M12 2l1.5 6.5L20 10l-6.5 1.5L12 18l-1.5-6.5L4 10l6.5-1.5z"/>
            </svg>

            <svg class="bg-icon bg-icon-sparkle-3" viewBox="0 0 24 24" fill="white">
                <path d="M12 2l1.5 6.5L20 10l-6.5 1.5L12 18l-1.5-6.5L4 10l6.5-1.5z"/>
            </svg>

            <div class="form-panel w-full sm:max-w-md mt-6 px-6 py-4 bg-white overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>