<x-app-layout>

    {{-- =====================================================
        PASTIKAN TAILWIND & ICON KE-LOAD
        (fallback CDN, jaga-jaga build Vite belum jalan)
    ====================================================== --}}

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0"
    >


<div class="py-12 min-h-screen bg-gradient-to-br from-orange-50 via-orange-50 to-pink-70 bg-opacity-90 backdrop-blur-sm">
 
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- =====================================================
                TITLE AKTIVITAS
            ====================================================== --}}

            <div class="flex flex-col sm:flex-row
                        sm:items-end
                        sm:justify-between
                        gap-3
                        mb-5">

                <div>

                    <div class="flex items-center gap-2 mb-2">

                        <span class="w-8 h-1 rounded-full bg-orange-200"></span>
                    </div>


                    <h2 class="text-2xl sm:text-3xl
                               font-bold
                               text-gray-800">

                        Aktivitas Terbaru
                    </h2>

                </div>


                {{-- LIHAT SEMUA --}}

                @if(isset($bookings) && $bookings->count() > 0)

                    <a
                        href="{{ route('activity.index') }}"
                        class="inline-flex
                               items-center
                               gap-1
                               text-orange-600
                               hover:text-orange-700
                               text-sm
                               font-semibold
                               transition
                               group"
                    >

                        Lihat semua aktivitas

                        <span
                            class="material-symbols-outlined
                                   text-lg
                                   transition-transform
                                   group-hover:translate-x-1"
                        >
                            arrow_forward
                        </span>

                    </a>

                @endif

            </div>



            {{-- =====================================================
                EMPTY STATE
            ====================================================== --}}

            @if(!isset($bookings) || $bookings->isEmpty())

                <div class="bg-white
                            rounded-[2rem]
                            border border-orange-100
                            shadow-[0_12px_35px_rgba(171,53,0,0.06)]
                            p-10 sm:p-14
                            text-center">

                    <div class="w-20 h-20
                                mx-auto
                                rounded-3xl
                                bg-orange-50
                                text-orange-500
                                flex items-center justify-center
                                mb-5">

                        <span class="material-symbols-outlined text-4xl">
                            calendar_month
                        </span>

                    </div>


                    <h3 class="text-xl
                               font-bold
                               text-gray-800">

                        Belum Ada Booking
                    </h3>


                    <p class="text-gray-400
                              text-sm
                              mt-2
                              max-w-md
                              mx-auto">

                        Kamu belum memiliki riwayat booking.
                        Yuk pilih layanan favoritmu dan buat appointment pertama.
                    </p>


                    <a
                        href="{{ route('booking.create') }}"
                        class="inline-flex
                               items-center
                               gap-2
                               mt-6
                               bg-orange-500
                               hover:bg-orange-600
                               text-white
                               px-6 py-3
                               rounded-xl
                               font-bold
                               text-sm
                               shadow-lg
                               shadow-orange-100
                               transition
                               hover:-translate-y-0.5">

                        <span class="material-symbols-outlined text-lg">
                            add
                        </span>

                        Booking Sekarang

                    </a>

                </div>


            @else


                {{-- =================================================
                    BOOKING LIST
                ================================================== --}}

                <div class="flex flex-col gap-5">

                    @foreach($bookings as $booking)

                        @php
                            $status = $booking->status ?? 'Menunggu';

                            $statusMeta = match(strtolower($status)) {

                                'selesai', 'completed' => [
                                    'class' => 'bg-green-50 text-green-700 border-green-100',
                                    'icon'  => 'check_circle',
                                ],

                                'dikonfirmasi', 'confirmed' => [
                                    'class' => 'bg-blue-50 text-blue-700 border-blue-100',
                                    'icon'  => 'verified',
                                ],

                                'dibatalkan', 'cancelled' => [
                                    'class' => 'bg-red-50 text-red-600 border-red-100',
                                    'icon'  => 'cancel',
                                ],

                                default => [
                                    'class' => 'bg-orange-50 text-orange-600 border-orange-100',
                                    'icon'  => 'schedule',
                                ],
                            };

                            $tanggalCarbon = \Carbon\Carbon::parse($booking->tanggal);
                        @endphp

                        <div
                            class="group
                                   bg-white
                                   rounded-[1.75rem]
                                   border border-orange-100
                                   shadow-[0_10px_30px_rgba(171,53,0,0.05)]
                                   hover:shadow-[0_15px_40px_rgba(171,53,0,0.10)]
                                   hover:border-orange-200
                                   transition-all
                                   duration-300
                                   p-5 sm:p-6"
                        >

                            <div class="flex flex-col sm:flex-row sm:items-center gap-5">


                                {{-- =================================================
                                    DATE BADGE
                                ================================================== --}}

                                <div
                                    class="flex-shrink-0
                                           w-full sm:w-24
                                           flex sm:flex-col
                                           items-center
                                           justify-center
                                           gap-2 sm:gap-1
                                           bg-orange-50
                                           border border-orange-100
                                           rounded-2xl
                                           py-3 sm:py-4"
                                >
                                    <span class="material-symbols-outlined text-orange-400 text-lg">
                                        calendar_month
                                    </span>

                                    <span class="text-2xl font-extrabold text-gray-800 leading-none">
                                        {{ $tanggalCarbon->format('d') }}
                                    </span>

                                    <span class="text-xs text-gray-500">
                                        {{ $tanggalCarbon->translatedFormat('M Y') }}
                                    </span>
                                </div>


                                {{-- DIVIDER --}}

                                <div class="hidden sm:block w-px self-stretch bg-orange-100"></div>


                                {{-- =================================================
                                    DETAIL
                                ================================================== --}}

                                <div class="flex-1 min-w-0">

                                    <h3 class="font-bold text-gray-800 text-base sm:text-lg mb-2">
                                        {{ $booking->layanan }}
                                    </h3>

                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-2 text-xs sm:text-sm text-gray-500">

                                        <span class="flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[16px] text-orange-400">calendar_month</span>
                                            {{ $tanggalCarbon->translatedFormat('l, d M Y') }}
                                        </span>

                                        <span class="text-gray-200">|</span>

                                        <span class="flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[16px] text-orange-400">schedule</span>
                                            {{ $booking->jam }}
                                        </span>

                                        <span class="text-gray-200">|</span>

                                        <span class="flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[16px] text-orange-400">payments</span>
                                            {{ $booking->pembayaran }}
                                        </span>

                                        <span
                                            class="inline-flex items-center gap-1.5
                                                   px-3 py-1.5
                                                   rounded-full
                                                   border
                                                   text-xs font-bold
                                                   {{ $statusMeta['class'] }}"
                                        >
                                            <span class="material-symbols-outlined text-[14px]">
                                                {{ $statusMeta['icon'] }}
                                            </span>
                                            {{ ucfirst($status) }}
                                        </span>

                                    </div>

                                </div>

                            </div>


                            {{-- =================================================
                                DETAIL BUTTON
                            ================================================== --}}

                            <div class="mt-5 pt-4 border-t border-orange-50 flex justify-center">

                                <a
                                    href="{{ route('activity.index') }}"
                                    class="inline-flex items-center gap-1.5
                                           border border-orange-200
                                           text-orange-600
                                           hover:bg-orange-50
                                           text-sm font-semibold
                                           px-5 py-2
                                           rounded-full
                                           transition"
                                >
                                    Lihat Detail
                                    <span class="material-symbols-outlined text-base">
                                        arrow_forward
                                    </span>
                                </a>

                            </div>

                        </div>

                    @endforeach

                </div>

            @endif

</x-app-layout>