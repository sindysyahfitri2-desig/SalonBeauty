@include('Header')

<main class="bg-[#fffaf7] text-gray-800 overflow-hidden">

    {{-- ===================================================== --}}
    {{-- HERO --}}
    {{-- ===================================================== --}}

    <section class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8
                    pt-10 pb-16 md:pt-16 md:pb-20">

        {{-- Background dekorasi --}}
        <div class="absolute -top-20 -left-20 w-72 h-72
                    bg-orange-200/30 rounded-full blur-3xl
                    pointer-events-none"></div>

        <div class="absolute top-20 right-0 w-80 h-80
                    bg-orange-100/50 rounded-full blur-3xl
                    pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row
                    items-center gap-12">

            {{-- TEXT --}}
            <div class="flex-1 text-center md:text-left">

                <p class="text-orange-500 font-bold text-sm
                          uppercase tracking-[0.2em] mb-3">
                    ManiPedi Bliss
                </p>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl
                           font-bold leading-tight text-gray-800">

                    Percantik
                    <span class="text-orange-500">
                        Kuku Anda
                    </span>

                    di ManiPedi Bliss
                </h1>

                <p class="mt-6 text-gray-500 text-base sm:text-lg
                          leading-8 max-w-xl mx-auto md:mx-0">

                    Rasakan pengalaman pampering terbaik dengan
                    layanan manicure dan pedicure kami.
                    Suasana nyaman dan hasil cantik menanti Anda.
                </p>

                <div class="mt-8">

                    @guest

                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2
                                  bg-orange-500 hover:bg-orange-600
                                  text-white font-semibold
                                  px-7 py-3.5 rounded-2xl
                                  shadow-lg shadow-orange-200
                                  hover:-translate-y-1
                                  transition-all duration-300">

                            <span class="material-symbols-outlined">
                                calendar_month
                            </span>

                            Mulai Booking

                            <span class="material-symbols-outlined">
                                arrow_forward
                            </span>

                        </a>

                    @else

                        <a href="{{ route('booking.create') }}"
                           class="inline-flex items-center gap-2
                                  bg-orange-500 hover:bg-orange-600
                                  text-white font-semibold
                                  px-7 py-3.5 rounded-2xl
                                  shadow-lg shadow-orange-200
                                  hover:-translate-y-1
                                  transition-all duration-300">

                            <span class="material-symbols-outlined">
                                calendar_month
                            </span>

                            Mulai Booking

                            <span class="material-symbols-outlined">
                                arrow_forward
                            </span>

                        </a>

                    @endguest

                </div>

            </div>


            {{-- IMAGE --}}
            <div class="flex-1 flex justify-center">

                <div class="relative">

                    <div class="absolute inset-0
                                bg-orange-300/30
                                rounded-full blur-3xl
                                scale-90"></div>

                    <div class="relative w-72 h-72
                                sm:w-80 sm:h-80
                                lg:w-96 lg:h-96
                                rounded-full overflow-hidden
                                border-8 border-white
                                shadow-2xl">

                        <img
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAdwV2kbTNe-npoU8F15W9kaLRIJW8HcD7uH-gEFxOC21wcmlRHjHDUhBu7erSuRqU18xTl5Fe7BbPxlBQruSF_kaH2VBqSgGf3ITfxFBM-_s7kg2bmuU42LsoyceYg8WMNCrd0KBvevOk3cDQZn-L8XQxyQq6e6n0SyVTkmnapeFNp-7Yq5UDitwErhfV1jD6GnSZilciwskXQjYIBkQPYipIA5DQGHeJvP9APPLniydBVVXG58tl3"
                            alt="Manicure ManiPedi Bliss"
                            class="w-full h-full object-cover"
                        >

                    </div>

                </div>

            </div>

        </div>

    </section>



    {{-- ===================================================== --}}
    {{-- LAYANAN --}}
    {{-- ===================================================== --}}

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

        <div class="text-center mb-12">

            <p class="text-orange-500 font-bold text-sm
                      uppercase tracking-[0.2em]">
                Layanan Kami
            </p>

            <h2 class="text-3xl sm:text-4xl font-bold mt-2">
                Pilihan Layanan Kami
            </h2>

            <p class="text-gray-500 mt-3 max-w-2xl mx-auto">
                Pilih perawatan favoritmu dan nikmati pengalaman
                manicure serta pedicure yang nyaman.
            </p>

        </div>


        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">

            {{-- LAYANAN 1 --}}
            <div class="group bg-white rounded-3xl p-5
                        border border-orange-100
                        shadow-sm hover:shadow-xl
                        hover:-translate-y-2
                        transition-all duration-300">

                <div class="h-52 rounded-2xl overflow-hidden">

                    <img
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCPmWpdIEueqGvkS92_TaGCcCLi5CzEmkje4yTkYOTIWWhxW49QgqbYWM__-GyMHY8FrVme3rUjfyCuGH3NjDs2kM49ESC1SUrouV1DgD7q94IhewwG5BBDQwZYYCofXH0I8GqxM6DxzUBIzHeEqag0AgH6nu_sywUDt9iqo7Acb_xL2tJLGDppOf7Vzkw6We6rLouaLyX7a7ySr7etB9-J5asTZE8Q00w0jzXsaYVf6B3I6rRqAa7p"
                        alt="Manicure Dasar"
                        class="w-full h-full object-cover
                               group-hover:scale-105
                               transition duration-500"
                    >

                </div>

                <div class="flex justify-between items-center mt-5">

                    <h3 class="text-xl font-bold">
                        Manicure Dasar
                    </h3>

                    <span class="bg-orange-50
                                 text-orange-600
                                 px-3 py-1.5
                                 rounded-full
                                 text-sm font-bold">
                        Rp 150.000
                    </span>

                </div>

                <p class="text-gray-500 text-sm leading-6 mt-3">
                    Perawatan kuku esensial untuk tampilan rapi
                    dan bersih setiap hari.
                </p>

            </div>


            {{-- LAYANAN 2 --}}
            <div class="group bg-white rounded-3xl p-5
                        border border-orange-100
                        shadow-sm hover:shadow-xl
                        hover:-translate-y-2
                        transition-all duration-300">

                <div class="h-52 rounded-2xl overflow-hidden">

                    <img
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCDgiuKNfxKZok8tH8dAPlniBqJfbHOJjSne4J-SclwDJPbNNL4OIXSl67cghvWMH4epck6XExICMGpWr1dViKiAtwFPWciQNkK9qfidtSYqCl7f3Dqyl1SYqx14RBh-JbmQmgjvFWx6OMNeuUvWACmPRmBF8IxO5MVQFZ1gdkga96dwUd_l6x2nXp3pM7T5L8PohRv2eWBHyDl1zztMJWMoeheWzYX94cyjmyqn46NAqAT7BA3zZBB"
                        alt="Pedicure Spa"
                        class="w-full h-full object-cover
                               group-hover:scale-105
                               transition duration-500"
                    >

                </div>

                <div class="flex justify-between items-center mt-5">

                    <h3 class="text-xl font-bold">
                        Pedicure Spa
                    </h3>

                    <span class="bg-orange-50
                                 text-orange-600
                                 px-3 py-1.5
                                 rounded-full
                                 text-sm font-bold">
                        Rp 250.000
                    </span>

                </div>

                <p class="text-gray-500 text-sm leading-6 mt-3">
                    Manjakan kaki dengan rendaman relaksasi
                    dan pijatan lembut.
                </p>

            </div>


            {{-- LAYANAN 3 --}}
            <div class="group bg-white rounded-3xl p-5
                        border border-orange-100
                        shadow-sm hover:shadow-xl
                        hover:-translate-y-2
                        transition-all duration-300">

                <div class="h-52 rounded-2xl overflow-hidden">

                    <img
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDP0hK7bxISenfPaUPFzeU-kxA0t1mmAr-uSC9foBw0DbE4eVb0tL0fmcDxv2qZ3ilbea-AIGwL1wR398AOoKFYh4PmfVgEa3qlCaVyQWXQ0CCqb-8GLzzgFqeCreN9i9cIRAkuh24l5HW9HD7maYdF20zAAGukd5mZ1BZHHTQB3TylIVySO_W5OFiNmZldDAkyi9F2gLNPe1dUm2GiiTDnt_JNtr7XjCv0RtvkOn9Ke5K_cGNlmsu9"
                        alt="Gel Polish Premium"
                        class="w-full h-full object-cover
                               group-hover:scale-105
                               transition duration-500"
                    >

                </div>

                <div class="flex justify-between items-center mt-5">

                    <h3 class="text-xl font-bold">
                        Gel Polish Premium
                    </h3>

                    <span class="bg-orange-50
                                 text-orange-600
                                 px-3 py-1.5
                                 rounded-full
                                 text-sm font-bold">
                        Rp 300.000
                    </span>

                </div>

                <p class="text-gray-500 text-sm leading-6 mt-3">
                    Warna tahan lama dengan kilau sempurna
                    hingga berminggu-minggu.
                </p>

            </div>

        </div>

    </section>



    {{-- ===================================================== --}}
    {{-- FASILITAS --}}
    {{-- ===================================================== --}}

    <section class="bg-[#fff5ee] py-16">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-12">

                <p class="text-orange-500 font-bold text-sm
                          uppercase tracking-[0.2em]">
                    Kenyamanan Anda
                </p>

                <h2 class="text-3xl sm:text-4xl font-bold mt-2">
                    Fasilitas & Peralatan
                </h2>

                <p class="text-gray-500 mt-3 max-w-2xl mx-auto">
                    Kami menggunakan fasilitas yang nyaman
                    dan peralatan berkualitas untuk memberikan
                    pengalaman perawatan terbaik.
                </p>

            </div>


            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @php
                    $fasilitas = [
                        [
                            'icon' => 'chair',
                            'judul' => 'Ruang Perawatan Nyaman',
                            'deskripsi' => 'Ruangan bersih, nyaman, dan tenang untuk membuat pengalaman perawatan Anda semakin menyenangkan.'
                        ],
                        [
                            'icon' => 'self_care',
                            'judul' => 'Area Relaxasi',
                            'deskripsi' => 'Nikmati suasana santai selama menunggu atau setelah mendapatkan perawatan dari tim kami.'
                        ],
                        [
                            'icon' => 'content_cut',
                            'judul' => 'Peralatan Manicure',
                            'deskripsi' => 'Peralatan manicure lengkap dan berkualitas untuk membantu menghasilkan perawatan kuku yang rapi.'
                        ],
                        [
                            'icon' => 'spa',
                            'judul' => 'Peralatan Pedicure',
                            'deskripsi' => 'Dilengkapi perlengkapan pedicure untuk memberikan perawatan kaki yang bersih dan nyaman.'
                        ],
                        [
                            'icon' => 'lightbulb',
                            'judul' => 'Lampu UV & LED',
                            'deskripsi' => 'Menggunakan lampu UV dan LED untuk membantu proses pengeringan gel polish secara cepat dan optimal.'
                        ],
                        [
                            'icon' => 'water_drop',
                            'judul' => 'Produk Berkualitas',
                            'deskripsi' => 'Kami menggunakan produk perawatan yang dipilih untuk memberikan hasil yang cantik dan tahan lama.'
                        ],
                    ];
                @endphp


                @foreach($fasilitas as $item)

                    <div class="bg-white rounded-3xl p-7
                                border border-orange-100
                                shadow-sm
                                hover:shadow-xl
                                hover:-translate-y-1
                                transition-all duration-300">

                        <div class="w-14 h-14 rounded-2xl
                                    bg-orange-50
                                    text-orange-500
                                    flex items-center justify-center
                                    mb-5">

                            <span class="material-symbols-outlined text-3xl">
                                {{ $item['icon'] }}
                            </span>

                        </div>

                        <h3 class="text-xl font-bold mb-2">
                            {{ $item['judul'] }}
                        </h3>

                        <p class="text-gray-500 text-sm leading-6">
                            {{ $item['deskripsi'] }}
                        </p>

                    </div>

                @endforeach

            </div>

        </div>

    </section>



    {{-- ===================================================== --}}
    {{-- REVIEW / TESTIMONI BERJALAN --}}
    {{-- ===================================================== --}}

    <section class="py-20 bg-[#fffaf7] overflow-hidden">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- JUDUL --}}

            <div class="text-center mb-12">

                <p class="text-orange-500 font-bold text-sm
                          uppercase tracking-[0.2em]">
                    Testimoni Pelanggan
                </p>

                <h2 class="text-3xl sm:text-4xl font-bold mt-2">
                    Kata Mereka Tentang Kami
                </h2>

                <p class="text-gray-500 mt-3">
                    Pengalaman cantik dan menyenangkan
                    dari pelanggan ManiPedi Bliss.
                </p>

            </div>


            {{-- SLIDER --}}

            <div class="relative">

                <div id="reviewViewport"
                     class="overflow-hidden">

                    <div id="reviewSlider"
                         class="flex gap-5
                                transition-transform
                                duration-700
                                ease-in-out">


                        {{-- REVIEW 1 --}}
                        <div class="review-card
                                    min-w-full
                                    sm:min-w-[48%]
                                    lg:min-w-[32%]">

                            <div class="bg-white rounded-3xl p-6
                                        border border-orange-100
                                        shadow-sm h-full">

                                <div class="flex gap-1
                                            text-orange-400 text-lg mb-4">

                                    ★ ★ ★ ★ ★

                                </div>

                                <p class="text-gray-600
                                          text-sm leading-7">

                                    "Pelayanannya bagus banget dan
                                    tempatnya nyaman. Hasil manicure
                                    juga rapi dan cantik. Pasti bakal
                                    balik lagi!"

                                </p>

                                <div class="flex items-center gap-3 mt-6">

                                    <div class="w-11 h-11 rounded-full
                                                bg-orange-100
                                                text-orange-500
                                                flex items-center
                                                justify-center
                                                font-bold">

                                        A

                                    </div>

                                    <div>

                                        <p class="font-bold">
                                            Amanda
                                        </p>

                                        <p class="text-xs text-gray-400">
                                            Pelanggan ManiPedi Bliss
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- REVIEW 2 --}}
                        <div class="review-card
                                    min-w-full
                                    sm:min-w-[48%]
                                    lg:min-w-[32%]">

                            <div class="bg-white rounded-3xl p-6
                                        border border-orange-100
                                        shadow-sm h-full">

                                <div class="flex gap-1
                                            text-orange-400 text-lg mb-4">

                                    ★ ★ ★ ★ ★

                                </div>

                                <p class="text-gray-600
                                          text-sm leading-7">

                                    "Suka banget sama hasil pedicurenya.
                                    Staff-nya ramah, prosesnya juga
                                    nyaman. Recommended banget!"

                                </p>

                                <div class="flex items-center gap-3 mt-6">

                                    <div class="w-11 h-11 rounded-full
                                                bg-orange-100
                                                text-orange-500
                                                flex items-center
                                                justify-center
                                                font-bold">

                                        S

                                    </div>

                                    <div>

                                        <p class="font-bold">
                                            Sarah
                                        </p>

                                        <p class="text-xs text-gray-400">
                                            Pelanggan ManiPedi Bliss
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- REVIEW 3 --}}
                        <div class="review-card
                                    min-w-full
                                    sm:min-w-[48%]
                                    lg:min-w-[32%]">

                            <div class="bg-white rounded-3xl p-6
                                        border border-orange-100
                                        shadow-sm h-full">

                                <div class="flex gap-1
                                            text-orange-400 text-lg mb-4">

                                    ★ ★ ★ ★ ★

                                </div>

                                <p class="text-gray-600
                                          text-sm leading-7">

                                    "Tempatnya aesthetic, pelayanannya
                                    cepat dan hasil gel polish-nya
                                    bagus banget. Warnanya juga sesuai
                                    request."

                                </p>

                                <div class="flex items-center gap-3 mt-6">

                                    <div class="w-11 h-11 rounded-full
                                                bg-orange-100
                                                text-orange-500
                                                flex items-center
                                                justify-center
                                                font-bold">

                                        N

                                    </div>

                                    <div>

                                        <p class="font-bold">
                                            Nindy
                                        </p>

                                        <p class="text-xs text-gray-400">
                                            Pelanggan ManiPedi Bliss
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- REVIEW 4 --}}
                        <div class="review-card
                                    min-w-full
                                    sm:min-w-[48%]
                                    lg:min-w-[32%]">

                            <div class="bg-white rounded-3xl p-6
                                        border border-orange-100
                                        shadow-sm h-full">

                                <div class="flex gap-1
                                            text-orange-400 text-lg mb-4">

                                    ★ ★ ★ ★ ★

                                </div>

                                <p class="text-gray-600
                                          text-sm leading-7">

                                    "Booking-nya mudah dan tidak ribet.
                                    Saya tinggal pilih layanan dan
                                    tanggal. Sangat membantu!"

                                </p>

                                <div class="flex items-center gap-3 mt-6">

                                    <div class="w-11 h-11 rounded-full
                                                bg-orange-100
                                                text-orange-500
                                                flex items-center
                                                justify-center
                                                font-bold">

                                        D

                                    </div>

                                    <div>

                                        <p class="font-bold">
                                            Dinda
                                        </p>

                                        <p class="text-xs text-gray-400">
                                            Pelanggan ManiPedi Bliss
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>


                    </div>

                </div>


                {{-- DOT --}}
                <div class="flex justify-center gap-2 mt-7">

                    <button
                        class="review-dot w-7 h-2 rounded-full
                               bg-orange-500 transition-all">
                    </button>

                    <button
                        class="review-dot w-2 h-2 rounded-full
                               bg-orange-200 transition-all">
                    </button>

                </div>

            </div>

        </div>

    </section>



    {{-- ===================================================== --}}
    {{-- CTA BOOKING --}}
    {{-- ===================================================== --}}

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">

        <div class="relative overflow-hidden
                    rounded-[2rem]
                    bg-gradient-to-r
                    from-orange-500
                    to-orange-400
                    p-8 sm:p-12
                    text-white
                    shadow-xl shadow-orange-200">

            <div class="absolute -right-20 -top-20
                        w-60 h-60
                        bg-white/10
                        rounded-full"></div>

            <div class="absolute -left-20 -bottom-20
                        w-60 h-60
                        bg-white/10
                        rounded-full"></div>


            <div class="relative z-10
                        flex flex-col md:flex-row
                        items-center justify-between gap-8">

                <div>

                    <p class="text-orange-100
                              font-semibold text-sm uppercase
                              tracking-wider">

                        ManiPedi Bliss

                    </p>

                    <h2 class="text-3xl sm:text-4xl
                               font-bold mt-2">

                        Siap Memanjakan Dirimu?

                    </h2>

                    <p class="text-orange-50 mt-3 max-w-xl">

                        Pilih layanan favoritmu dan buat appointment
                        sekarang.

                    </p>

                </div>


                @guest

                    <a href="{{ route('login') }}"
                       class="flex-shrink-0
                              bg-white text-orange-500
                              hover:bg-orange-50
                              px-7 py-3.5
                              rounded-2xl
                              font-bold
                              transition">

                        Booking Sekarang

                    </a>

                @else

                    <a href="{{ route('booking.index') }}"
                       class="flex-shrink-0
                              bg-white text-orange-500
                              hover:bg-orange-50
                              px-7 py-3.5
                              rounded-2xl
                              font-bold
                              transition">

                        Booking Sekarang

                    </a>

                @endguest

            </div>

        </div>

    </section>

</main>



{{-- ===================================================== --}}
{{-- BOTTOM NAVIGATION MOBILE --}}
{{-- ===================================================== --}}

<nav class="fixed bottom-0 left-0 right-0 z-50
            md:hidden
            bg-white/95
            backdrop-blur-xl
            border-t border-orange-100
            shadow-[0_-5px_25px_rgba(171,53,0,0.10)]">

    <div class="flex justify-around items-center px-3 py-3">

        <a href="/"
           class="flex flex-col items-center
                  text-orange-500">

            <span class="material-symbols-outlined">
                home
            </span>

            <span class="text-[11px] mt-1 font-semibold">
                Home
            </span>

        </a>


        <a href="#"
           class="flex flex-col items-center
                  text-gray-400 hover:text-orange-500">

            <span class="material-symbols-outlined">
                spa
            </span>

            <span class="text-[11px] mt-1 font-semibold">
                Layanan
            </span>

        </a>


        @auth

            <a href="{{ route('booking.index') }}"
               class="flex flex-col items-center
                      text-gray-400 hover:text-orange-500">

                <span class="material-symbols-outlined">
                    calendar_month
                </span>

                <span class="text-[11px] mt-1 font-semibold">
                    Booking
                </span>

            </a>

        @else

            <a href="{{ route('login') }}"
               class="flex flex-col items-center
                      text-gray-400 hover:text-orange-500">

                <span class="material-symbols-outlined">
                    calendar_month
                </span>

                <span class="text-[11px] mt-1 font-semibold">
                    Booking
                </span>

            </a>

        @endauth


        @auth

            <a href="{{ route('profile.edit') }}"
               class="flex flex-col items-center
                      text-gray-400 hover:text-orange-500">

                <span class="material-symbols-outlined">
                    person
                </span>

                <span class="text-[11px] mt-1 font-semibold">
                    Profile
                </span>

            </a>

        @else

            <a href="{{ route('login') }}"
               class="flex flex-col items-center
                      text-gray-400 hover:text-orange-500">

                <span class="material-symbols-outlined">
                    person
                </span>

                <span class="text-[11px] mt-1 font-semibold">
                    Login
                </span>

            </a>

        @endauth

    </div>

</nav>



{{-- ===================================================== --}}
{{-- JAVASCRIPT REVIEW --}}
{{-- ===================================================== --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const slider = document.getElementById('reviewSlider');

    const cards = document.querySelectorAll('.review-card');

    const dots = document.querySelectorAll('.review-dot');

    if (!slider || cards.length === 0) {
        return;
    }


    let current = 0;


    function getCardsPerView() {

        if (window.innerWidth >= 1024) {
            return 3;
        }

        if (window.innerWidth >= 640) {
            return 2;
        }

        return 1;
    }


    function getMaxIndex() {

        const cardsPerView = getCardsPerView();

        return Math.max(
            0,
            cards.length - cardsPerView
        );
    }


    function updateSlider() {

        const cardsPerView = getCardsPerView();

        const maxIndex = getMaxIndex();


        if (current > maxIndex) {
            current = 0;
        }


        const cardWidth = cards[0].offsetWidth;

        const gap = 20;


        slider.style.transform =
            `translateX(-${current * (cardWidth + gap)}px)`;


        /*
         * Karena desktop hanya memiliki
         * 2 posisi slide, dot disederhanakan
         */

        let activeDot = 0;

        if (current > 0) {
            activeDot = 1;
        }


        dots.forEach(function (dot, index) {

            dot.classList.remove(
                'bg-orange-500',
                'w-7'
            );

            dot.classList.add(
                'bg-orange-200',
                'w-2'
            );


            if (index === activeDot) {

                dot.classList.remove(
                    'bg-orange-200',
                    'w-2'
                );

                dot.classList.add(
                    'bg-orange-500',
                    'w-7'
                );

            }

        });

    }


    setInterval(function () {

        const maxIndex = getMaxIndex();


        if (maxIndex === 0) {
            return;
        }


        if (current >= maxIndex) {

            current = 0;

        } else {

            current++;

        }


        updateSlider();

    }, 4000);


    dots.forEach(function (dot, index) {

        dot.addEventListener('click', function () {

            const maxIndex = getMaxIndex();

            current = Math.min(index, maxIndex);

            updateSlider();

        });

    });


    window.addEventListener(
        'resize',
        updateSlider
    );


    updateSlider();

});

</script>



{{-- FOOTER --}}
@include('Footer')