<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>ManiPedi Bliss - Booking</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;700&amp;family=Plus+Jakarta+Sans:wght@700;800&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "tertiary": "#665c5a",
                        "primary-container": "#ff6b35",
                        "error": "#ba1a1a",
                        "surface-container-high": "#eae7e7",
                        "secondary": "#ab2c5d",
                        "outline-variant": "#e1bfb5",
                        "surface-bright": "#fcf9f8",
                        "surface-container-highest": "#e4e2e1",
                        "primary": "#ab3500",
                        "error-container": "#ffdad6",
                        "surface-container-lowest": "#ffffff",
                        "secondary-fixed-dim": "#ffb1c5",
                        "tertiary-container": "#a39794",
                        "on-secondary-fixed-variant": "#8b0e45",
                        "on-error-container": "#93000a",
                        "surface-dim": "#dcd9d9",
                        "secondary-fixed": "#ffd9e1",
                        "on-surface-variant": "#594139",
                        "on-tertiary-fixed-variant": "#4e4543",
                        "on-primary-fixed": "#390c00",
                        "on-secondary": "#ffffff",
                        "inverse-primary": "#ffb59d",
                        "inverse-on-surface": "#f3f0f0",
                        "on-tertiary-fixed": "#211a18",
                        "surface-container-low": "#f6f3f2",
                        "tertiary-fixed": "#eedfdc",
                        "on-primary-container": "#5f1900",
                        "on-error": "#ffffff",
                        "surface-container": "#f0eded",
                        "background": "#fcf9f8",
                        "tertiary-fixed-dim": "#d1c4c1",
                        "inverse-surface": "#303030",
                        "on-background": "#1b1c1c",
                        "primary-fixed": "#ffdbd0",
                        "on-surface": "#1b1c1c",
                        "secondary-container": "#fd6c9c",
                        "outline": "#8d7168",
                        "on-secondary-container": "#6e0034",
                        "on-primary-fixed-variant": "#832600",
                        "on-tertiary": "#ffffff",
                        "surface": "#fcf9f8",
                        "primary-fixed-dim": "#ffb59d",
                        "on-tertiary-container": "#38302e",
                        "on-secondary-fixed": "#3f001b",
                        "surface-variant": "#e4e2e1",
                        "on-primary": "#ffffff",
                        "surface-tint": "#ab3500"
                    },
                    "borderRadius": {
                        "DEFAULT": "1rem",
                        "lg": "2rem",
                        "xl": "3rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "section-padding": "80px",
                        "gutter": "24px",
                        "container-max-width": "1200px",
                        "base": "8px",
                        "stack-gap": "16px"
                    },
                    "fontFamily": {
                        "body-md": ["Be Vietnam Pro"],
                        "label-bold": ["Be Vietnam Pro"],
                        "headline-display": ["Plus Jakarta Sans"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "body-lg": ["Be Vietnam Pro"],
                        "label-sm": ["Be Vietnam Pro"],
                        "headline-lg-mobile": ["Plus Jakarta Sans"]
                    },
                    "fontSize": {
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "label-bold": ["14px", { "lineHeight": "20px", "fontWeight": "700" }],
                        "headline-display": ["56px", { "lineHeight": "64px", "letterSpacing": "-0.02em", "fontWeight": "800" }],
                        "headline-lg": ["40px", { "lineHeight": "48px", "letterSpacing": "-0.01em", "fontWeight": "700" }],
                        "headline-md": ["24px", { "lineHeight": "32px", "fontWeight": "700" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "label-sm": ["12px", { "lineHeight": "16px", "fontWeight": "500" }],
                        "headline-lg-mobile": ["32px", { "lineHeight": "40px", "fontWeight": "700" }]
                    }
                }
            }
        }
    </script>
    <style>
        .bubbly-shape {
            border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
            animation: morph 8s ease-in-out infinite;
        }

        @keyframes morph {
            0% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
            50% { border-radius: 30% 60% 70% 40% / 50% 60% 30% 60%; }
            100% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
        }

        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>

<body class="bg-surface text-on-surface font-body-md min-h-screen overflow-x-hidden pt-[80px] pb-[100px] md:pb-0">

<!-- TopNavBar -->
<header class="fixed top-0 w-full z-50 bg-surface/90 backdrop-blur-md shadow-sm hidden md:block">

    <div class="flex justify-between items-center px-8 py-4 max-w-container-max-width mx-auto">

        <!-- LOGO -->
        <div class="font-headline-md text-headline-md text-primary font-extrabold">
            ManiPedi Bliss
        </div>

        <!-- NAVIGATION -->
       <nav class="flex gap-6 font-body-md text-body-md">
    <a
        href="/"
        class="{{ request()->is('/') 
            ? 'text-primary font-bold border-b-2 border-[#f6c453] pb-1' 
            : 'text-on-surface-variant hover:text-primary transition-colors hover:scale-105 transition-transform duration-200' }}">
        Home
    </a>

    <a
        href="/Contact"
        class="{{ request()->is('Contact') 
            ? 'text-primary font-bold border-b-2 border-[#f6c453] pb-1' 
            : 'text-on-surface-variant hover:text-primary transition-colors hover:scale-105 transition-transform duration-200' }}">
        Contact
    </a>

    <a
        href="/About"
        class="{{ request()->is('About') 
            ? 'text-primary font-bold border-b-2 border-[#f6c453] pb-1' 
            : 'text-on-surface-variant hover:text-primary transition-colors hover:scale-105 transition-transform duration-200' }}">
        About
    </a>
</nav>

        <!-- BAGIAN AKUN + BOOKING -->
        <div class="flex items-center gap-3">

            @guest
                {{-- LOGIN --}}
                <a
                    href="{{ route('login') }}"
                    class="px-5 py-3 rounded-full text-primary font-bold hover:bg-primary-fixed transition-all"
                >
                    Login
                </a>

                {{-- REGISTER --}}
                <a
                    href="{{ route('register') }}"
                    class="px-5 py-3 rounded-full border-2 border-primary text-primary font-bold hover:bg-primary hover:text-white transition-all"
                >
                    Register
                </a>

                {{-- BOOKING UNTUK BELUM LOGIN --}}
                <a
                    href="{{ route('login') }}"
                    class="bg-primary-container text-on-primary-container px-7 py-4 rounded-full font-bold shadow-sm hover:scale-105 hover:shadow-lg transition-all duration-300"
                >
                    Booking Sekarang
                </a>
            @else
                {{-- DASHBOARD UNTUK USER YANG SUDAH LOGIN --}}
                <a
                    href="{{ route('dashboard') }}"
                    class="px-6 py-3 rounded-full bg-primary-fixed text-primary font-bold hover:bg-primary hover:text-white transition-all duration-300"
                >
                    Dashboard
                </a>

                {{-- BOOKING UNTUK USER YANG SUDAH LOGIN --}}
                <a
                    href="{{ route('booking.index') }}"
                    class="bg-primary-container text-on-primary-container px-7 py-4 rounded-full font-bold shadow-sm hover:scale-105 hover:shadow-lg transition-all duration-300"
                >
                    Booking Sekarang
                </a>
            @endguest

        </div>
        <!-- /BAGIAN AKUN + BOOKING -->

    </div>

</header>