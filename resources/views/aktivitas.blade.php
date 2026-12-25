<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Aktivitas Booking Saya') }}
        </h2>
    </x-slot>


    <div class="py-12 bg-[#f9f8f7] min-h-screen">

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">


            <!-- ========================================= -->
            <!-- HEADER CARD -->
            <!-- ========================================= -->

            <div
                class="bg-white
                       rounded-[1.75rem]
                       p-6 sm:p-8
                       shadow-[0_15px_40px_rgba(171,53,0,0.08)]
                       relative overflow-hidden
                       mb-6"
            >

                <div
                    class="absolute -top-16 -right-16
                           w-40 h-40
                           bg-orange-200/50
                           rounded-full blur-3xl
                           pointer-events-none">
                </div>

                <div class="relative z-10 flex items-center gap-4">

                    <div
                        class="w-12 h-12
                               bg-orange-100
                               text-orange-600
                               rounded-full
                               flex items-center justify-center
                               flex-shrink-0"
                    >
                        <span class="material-symbols-outlined text-2xl">
                            history
                        </span>
                    </div>

                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
                            Riwayat Booking
                        </h1>
                        <p class="text-gray-500 text-sm mt-0.5">
                            Semua jadwal appointment kamu ada di sini.
                        </p>
                    </div>

                </div>

            </div>


            <!-- ========================================= -->
            <!-- LIST BOOKING -->
            <!-- ========================================= -->

            @if($bookings->isEmpty())

                <!-- EMPTY STATE -->

                <div
                    class="bg-white
                           rounded-[1.75rem]
                           p-10
                           shadow-[0_15px_40px_rgba(171,53,0,0.08)]
                           text-center"
                >

                    <div
                        class="inline-flex items-center justify-center
                               w-14 h-14
                               bg-orange-50
                               text-orange-400
                               rounded-full mb-4"
                    >
                        <span class="material-symbols-outlined text-3xl">
                            calendar_month
                        </span>
                    </div>

                    <p class="font-semibold text-gray-700">
                        Belum ada booking
                    </p>

                    <p class="text-gray-400 text-sm mt-1 mb-5">
                        Yuk booking layanan pertamamu sekarang.
                    </p>

                    <a
                        href="{{ route('booking.create') }}"
                        class="inline-flex items-center gap-2
                               bg-orange-500 hover:bg-orange-600
                               text-white text-sm font-semibold
                               px-5 py-2.5 rounded-xl
                               transition-all"
                    >
                        <span class="material-symbols-outlined text-lg">add</span>
                        Booking Sekarang
                    </a>

                </div>

            @else

                <div class="flex flex-col gap-4">

                    @foreach($bookings as $booking)

                        <div
                            class="bg-white
                                   rounded-2xl
                                   p-5 sm:p-6
                                   shadow-[0_10px_30px_rgba(171,53,0,0.06)]
                                   border border-orange-50
                                   hover:border-orange-200
                                   transition-all"
                        >

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                                <!-- LEFT: INFO -->

                                <div class="flex items-start gap-4">

                                    <div
                                        class="w-11 h-11
                                               bg-orange-100
                                               text-orange-600
                                               rounded-xl
                                               flex items-center justify-center
                                               flex-shrink-0"
                                    >
                                        <span class="material-symbols-outlined">
                                            spa
                                        </span>
                                    </div>

                                    <div>

                                        <p class="font-bold text-gray-800 text-sm sm:text-base">
                                            {{ $booking->layanan }}
                                        </p>

                                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-1.5 text-xs sm:text-sm text-gray-500">

                                            <span class="flex items-center gap-1">
                                                <span class="material-symbols-outlined text-[16px]">calendar_month</span>
                                                {{ \Carbon\Carbon::parse($booking->tanggal)->translatedFormat('d M Y') }}
                                            </span>

                                            <span class="flex items-center gap-1">
                                                <span class="material-symbols-outlined text-[16px]">schedule</span>
                                                {{ $booking->jam }}
                                            </span>

                                            <span class="flex items-center gap-1">
                                                <span class="material-symbols-outlined text-[16px]">payments</span>
                                                {{ $booking->pembayaran }}
                                            </span>

                                        </div>

                                    </div>

                                </div>


                                <!-- RIGHT: STATUS -->

                                <div class="flex sm:justify-end">

                                    @php
                                        $status = $booking->status ?? 'Menunggu';

                                        $statusColor = match(strtolower($status)) {
                                            'selesai', 'completed' => 'bg-green-100 text-green-700',
                                            'dikonfirmasi', 'confirmed' => 'bg-blue-100 text-blue-700',
                                            'dibatalkan', 'cancelled' => 'bg-red-100 text-red-600',
                                            default => 'bg-orange-100 text-orange-600',
                                        };
                                    @endphp

                                    <span
                                        class="inline-flex items-center
                                               px-3 py-1.5
                                               rounded-full
                                               text-xs font-semibold
                                               {{ $statusColor }}"
                                    >
                                        {{ ucfirst($status) }}
                                    </span>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @endif

        </div>

    </div>

</x-app-layout>