<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Booking - ManiPedi Bliss</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Material Symbols -->
    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0">

    <style>
        body {
            background: #fff7f2;
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
        }
    </style>
</head>

<body class="min-h-screen text-gray-800">

    <!-- ========================================= -->
    <!-- BACK TO HOME -->
    <!-- ========================================= -->

    <div class="max-w-4xl mx-auto px-4 pt-5">

        <a href="/"
            class="inline-flex items-center gap-2
                   text-orange-600 hover:text-orange-700
                   font-semibold text-sm
                   transition-all duration-200
                   hover:-translate-x-1">

            <span class="material-symbols-outlined text-xl">
                arrow_back
            </span>

            Kembali ke Home

        </a>

    </div>


    <!-- ========================================= -->
    <!-- BOOKING -->
    <!-- ========================================= -->

    <main id="booking" class="px-4 pt-5 pb-24">

        <div
            class="max-w-4xl mx-auto
                   bg-white
                   rounded-[2rem]
                   p-5 sm:p-7 md:p-9
                   shadow-[0_15px_40px_rgba(171,53,0,0.08)]
                   relative overflow-hidden">

            <!-- Decorative Orange Circle -->

            <div
                class="absolute -top-20 -right-20
                       w-48 h-48
                       bg-orange-200/50
                       rounded-full blur-3xl
                       pointer-events-none">
            </div>

            <div
                class="absolute -bottom-20 -left-20
                       w-48 h-48
                       bg-orange-100
                       rounded-full blur-3xl
                       pointer-events-none">
            </div>


            <!-- ========================================= -->
            <!-- TITLE -->
            <!-- ========================================= -->

            <div class="text-center relative z-10 mb-7">

                <div
                    class="inline-flex items-center justify-center
                           w-12 h-12
                           bg-orange-100
                           text-orange-600
                           rounded-full mb-3">

                    <span class="material-symbols-outlined text-2xl">
                        calendar_month
                    </span>

                </div>

                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
                    Booking Appointment
                </h1>

                <p class="text-gray-500 text-sm mt-1">
                    Pilih layanan dan jadwal yang tersedia.
                </p>

            </div>


            <!-- ========================================= -->
            <!-- SUCCESS -->
            <!-- ========================================= -->

            @if(session('success'))

                <div
                    class="relative z-20 mb-5
                           bg-green-50
                           border border-green-200
                           text-green-700
                           px-4 py-3
                           rounded-xl text-sm">

                    <div class="flex items-center gap-2">

                        <span class="material-symbols-outlined text-lg">
                            check_circle
                        </span>

                        <span>
                            {{ session('success') }}
                        </span>

                    </div>

                </div>

            @endif


            <!-- ========================================= -->
            <!-- ERROR -->
            <!-- ========================================= -->

            @if($errors->any())

                <div
                    class="relative z-20 mb-5
                           bg-red-50
                           border border-red-200
                           text-red-700
                           px-4 py-3
                           rounded-xl text-sm">

                    <div class="flex items-start gap-2">

                        <span class="material-symbols-outlined text-lg">
                            error
                        </span>

                        <div>

                            <p class="font-bold mb-1">
                                Booking gagal.
                            </p>

                            <ul class="list-disc ml-4">

                                @foreach($errors->all() as $error)

                                    <li>
                                        {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>

                    </div>

                </div>

            @endif


            <!-- ========================================= -->
            <!-- FORM -->
            <!-- ========================================= -->

            <form
                action="{{ route('booking.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="flex flex-col gap-6 relative z-10">

                @csrf


                <!-- ========================================= -->
                <!-- 1. LAYANAN -->
                <!-- ========================================= -->

                <div>

                    <label class="block font-semibold text-sm text-gray-700 mb-3">
                        1. Pilih Layanan
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

                        <!-- MANICURE -->

                        <label class="cursor-pointer">

                            <input
                                type="radio"
                                name="layanan"
                                value="Manicure Dasar"
                                class="peer sr-only"
                                {{ old('layanan', 'Manicure Dasar') == 'Manicure Dasar' ? 'checked' : '' }}
                                required>

                            <div
                                class="h-full px-4 py-3
                                       rounded-xl
                                       border-2 border-gray-200
                                       bg-white
                                       peer-checked:border-orange-500
                                       peer-checked:bg-orange-50
                                       transition-all">

                                <div class="font-semibold text-sm">
                                    Manicure Dasar
                                </div>

                                <div class="text-xs text-gray-500 mt-1">
                                    Rp 150.000
                                </div>

                            </div>

                        </label>


                        <!-- PEDICURE -->

                        <label class="cursor-pointer">

                            <input
                                type="radio"
                                name="layanan"
                                value="Pedicure Spa"
                                class="peer sr-only"
                                {{ old('layanan') == 'Pedicure Spa' ? 'checked' : '' }}>

                            <div
                                class="h-full px-4 py-3
                                       rounded-xl
                                       border-2 border-gray-200
                                       bg-white
                                       peer-checked:border-orange-500
                                       peer-checked:bg-orange-50
                                       transition-all">

                                <div class="font-semibold text-sm">
                                    Pedicure Spa
                                </div>

                                <div class="text-xs text-gray-500 mt-1">
                                    Rp 250.000
                                </div>

                            </div>

                        </label>


                        <!-- GEL -->

                        <label class="cursor-pointer">

                            <input
                                type="radio"
                                name="layanan"
                                value="Gel Polish Premium"
                                class="peer sr-only"
                                {{ old('layanan') == 'Gel Polish Premium' ? 'checked' : '' }}>

                            <div
                                class="h-full px-4 py-3
                                       rounded-xl
                                       border-2 border-gray-200
                                       bg-white
                                       peer-checked:border-orange-500
                                       peer-checked:bg-orange-50
                                       transition-all">

                                <div class="font-semibold text-sm">
                                    Gel Polish Premium
                                </div>

                                <div class="text-xs text-gray-500 mt-1">
                                    Rp 300.000
                                </div>

                            </div>

                        </label>

                    </div>

                </div>


                <!-- ========================================= -->
                <!-- 2. TANGGAL -->
                <!-- ========================================= -->

                <div>

                    <label class="block font-semibold text-sm text-gray-700 mb-3">
                        2. Pilih Tanggal
                    </label>

                    <div class="relative">

                        <span
                            class="material-symbols-outlined
                                   absolute left-4 top-1/2
                                   -translate-y-1/2
                                   text-orange-500
                                   pointer-events-none">
                            calendar_month
                        </span>

                        <input
                            type="date"
                            name="tanggal"
                            value="{{ old('tanggal') }}"
                            min="{{ date('Y-m-d') }}"
                            required
                            class="w-full
                                   bg-orange-50
                                   border border-orange-100
                                   rounded-xl
                                   pl-12 pr-4
                                   py-3
                                   text-sm
                                   focus:outline-none
                                   focus:ring-2
                                   focus:ring-orange-300">

                    </div>

                    <p class="text-xs text-gray-400 mt-1">
                        Pilih tanggal kedatangan.
                    </p>

                </div>


                <!-- ========================================= -->
                <!-- 3. JAM -->
                <!-- ========================================= -->

                <div>

                    <label class="block font-semibold text-sm text-gray-700 mb-3">
                        3. Pilih Jam
                    </label>

                    <div
                        class="max-h-52
                               overflow-y-auto
                               pr-1">

                        <div
                            class="grid
                                   grid-cols-3
                                   sm:grid-cols-4
                                   md:grid-cols-6
                                   gap-2">

                            @php

                                $jamList = [
                                    '09:00',
                                    '09:30',
                                    '10:00',
                                    '10:30',
                                    '11:00',
                                    '11:30',
                                    '12:00',
                                    '12:30',
                                    '13:00',
                                    '13:30',
                                    '14:00',
                                    '14:30',
                                    '15:00',
                                    '15:30',
                                    '16:00',
                                    '16:30',
                                    '17:00',
                                ];

                            @endphp


                            @foreach($jamList as $jam)

                                <label class="cursor-pointer">

                                    <input
                                        type="radio"
                                        name="jam"
                                        value="{{ $jam }}"
                                        class="peer sr-only"
                                        {{ old('jam') == $jam ? 'checked' : '' }}
                                        required>

                                    <div
                                        class="text-center
                                               py-2
                                               rounded-lg
                                               border
                                               border-gray-200
                                               bg-white
                                               text-gray-600
                                               text-sm
                                               font-semibold
                                               peer-checked:bg-orange-500
                                               peer-checked:text-white
                                               peer-checked:border-orange-500
                                               hover:border-orange-400
                                               transition-all">

                                        {{ $jam }}

                                    </div>

                                </label>

                            @endforeach

                        </div>

                    </div>

                    <p class="text-xs text-gray-400 mt-2">
                        Scroll ke bawah untuk melihat jam lainnya.
                    </p>

                </div>


                <!-- ========================================= -->
                <!-- 4. DATA CUSTOMER -->
                <!-- ========================================= -->

                <div>

                    <label class="block font-semibold text-sm text-gray-700 mb-3">
                        4. Data Diri
                    </label>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <!-- NAMA -->

                        <div>

                            <label class="block text-xs font-semibold text-gray-600 mb-2">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="nama"
                                value="{{ old('nama') }}"
                                placeholder="Masukkan nama Anda"
                                required
                                class="w-full
                                       bg-orange-50
                                       border border-orange-100
                                       rounded-xl
                                       px-4 py-3
                                       text-sm
                                       focus:outline-none
                                       focus:ring-2
                                       focus:ring-orange-300">

                        </div>


                        <!-- TELEPON -->

                        <div>

                            <label class="block text-xs font-semibold text-gray-600 mb-2">
                                Nomor WhatsApp
                            </label>

                            <input
                                type="tel"
                                name="no_telepon"
                                value="{{ old('no_telepon') }}"
                                placeholder="08xx xxxx xxxx"
                                required
                                class="w-full
                                       bg-orange-50
                                       border border-orange-100
                                       rounded-xl
                                       px-4 py-3
                                       text-sm
                                       focus:outline-none
                                       focus:ring-2
                                       focus:ring-orange-300">

                        </div>

                    </div>

                </div>


                <!-- ========================================= -->
                <!-- 5. PEMBAYARAN -->
                <!-- ========================================= -->

                <div>

                    <label class="block font-semibold text-sm text-gray-700 mb-3">
                        5. Pilih Pembayaran
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                        <!-- CASH -->

                        <label class="cursor-pointer">

                            <input
                                type="radio"
                                name="metode_pembayaran"
                                value="Cash"
                                class="peer sr-only"
                                {{ old('metode_pembayaran', 'Cash') == 'Cash' ? 'checked' : '' }}
                                required>

                            <div
                                class="border-2
                                       border-gray-200
                                       rounded-xl
                                       p-4
                                       bg-white
                                       peer-checked:border-orange-500
                                       peer-checked:bg-orange-50
                                       transition-all">

                                <div class="flex items-center gap-3">

                                    <div
                                        class="w-10 h-10
                                               rounded-full
                                               bg-orange-100
                                               text-orange-600
                                               flex items-center
                                               justify-center">

                                        <span class="material-symbols-outlined">
                                            payments
                                        </span>

                                    </div>

                                    <div>

                                        <p class="font-semibold text-sm">
                                            Cash
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            Bayar langsung di salon
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </label>


                        <!-- QRIS -->

                        <label class="cursor-pointer">

                            <input
                                type="radio"
                                name="metode_pembayaran"
                                value="QRIS"
                                class="peer sr-only"
                                {{ old('metode_pembayaran') == 'QRIS' ? 'checked' : '' }}>

                            <div
                                class="border-2
                                       border-gray-200
                                       rounded-xl
                                       p-4
                                       bg-white
                                       peer-checked:border-orange-500
                                       peer-checked:bg-orange-50
                                       transition-all">

                                <div class="flex items-center gap-3">

                                    <img
                                        src="{{ asset('asset/images/qris.png') }}"
                                        alt="QRIS"
                                        class="w-12 h-12
                                               object-contain
                                               rounded-lg
                                               border
                                               border-gray-200">

                                    <div>

                                        <p class="font-semibold text-sm">
                                            QRIS
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            Scan QR untuk pembayaran
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </label>

                    </div>


                    <!-- ========================================= -->
                    <!-- GAMBAR QRIS -->
                    <!-- ========================================= -->

                    <div
                        id="qrisImageWrapper"
                        class="hidden mt-4
                               border-2 border-orange-200
                               rounded-2xl
                               p-5
                               bg-orange-50
                               text-center">

                        <img
                            src="{{ asset('asset/images/qris.png') }}"
                            alt="QRIS Payment"
                            class="w-48 sm:w-56
                                   mx-auto
                                   rounded-lg
                                   border border-gray-200
                                   bg-white
                                   p-2">

                        <p class="text-xs text-gray-500 mt-3">
                            Scan QR di atas menggunakan aplikasi
                            e-wallet atau mobile banking Anda.
                        </p>

                    </div>


                    <!-- ========================================= -->
                    <!-- BUKTI PEMBAYARAN -->
                    <!-- ========================================= -->

                    <div class="mt-6">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Bukti Pembayaran
                        </label>

                        <input
                            type="file"
                            name="bukti_pembayaran"
                            accept="image/*"
                            class="w-full
                                   rounded-xl
                                   border border-orange-200
                                   bg-orange-50
                                   p-3
                                   text-sm
                                   cursor-pointer
                                   file:mr-4
                                   file:rounded-lg
                                   file:border-0
                                   file:bg-orange-500
                                   file:px-4
                                   file:py-2
                                   file:text-white
                                   file:font-semibold
                                   hover:file:bg-orange-600
                                   focus:outline-none
                                   focus:ring-2
                                   focus:ring-orange-300">

                        <p class="text-xs text-gray-500 mt-2">
                            Upload screenshot atau foto bukti pembayaran.
                            Format gambar mengikuti file gambar yang didukung perangkat.
                        </p>

                        @error('bukti_pembayaran')

                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>

                </div>


                <!-- ========================================= -->
                <!-- RINGKASAN -->
                <!-- ========================================= -->

                <div
                    class="bg-orange-50
                           border border-orange-100
                           rounded-2xl
                           p-5">

                    <div class="flex items-center gap-2 mb-4">

                        <span class="material-symbols-outlined text-orange-500">
                            receipt_long
                        </span>

                        <h3 class="font-bold text-base">
                            Ringkasan Booking
                        </h3>

                    </div>


                    <div class="space-y-2 text-sm">

                        <div class="flex justify-between gap-4">

                            <span class="text-gray-500">
                                Layanan
                            </span>

                            <span
                                id="summaryLayanan"
                                class="font-semibold text-right">

                                {{ old('layanan', 'Manicure Dasar') }}

                            </span>

                        </div>


                        <div class="flex justify-between gap-4">

                            <span class="text-gray-500">
                                Tanggal
                            </span>

                            <span
                                id="summaryTanggal"
                                class="font-semibold text-right">

                                Belum dipilih

                            </span>

                        </div>


                        <div class="flex justify-between gap-4">

                            <span class="text-gray-500">
                                Jam
                            </span>

                            <span
                                id="summaryJam"
                                class="font-semibold text-right">

                                Belum dipilih

                            </span>

                        </div>


                        <div class="flex justify-between gap-4">

                            <span class="text-gray-500">
                                Pembayaran
                            </span>

                            <span
                                id="summaryPembayaran"
                                class="font-semibold text-right">

                                {{ old('metode_pembayaran', 'Cash') }}

                            </span>

                        </div>

                    </div>

                </div>


                <!-- ========================================= -->
                <!-- BUTTON -->
                <!-- ========================================= -->

                <button
                    type="submit"
                    class="w-full
                           bg-orange-500
                           hover:bg-orange-600
                           text-white
                           py-3.5
                           rounded-xl
                           font-bold
                           text-base
                           shadow-lg
                           shadow-orange-200
                           hover:-translate-y-0.5
                           transition-all duration-200">

                    <span class="material-symbols-outlined align-middle mr-1">
                        calendar_check
                    </span>

                    Booking Sekarang

                </button>

            </form>

        </div>

    </main>


    <!-- ========================================= -->
    <!-- JAVASCRIPT -->
    <!-- ========================================= -->

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            // ========================================
            // LAYANAN
            // ========================================

            const layananInputs =
                document.querySelectorAll('input[name="layanan"]');

            const summaryLayanan =
                document.getElementById('summaryLayanan');

            layananInputs.forEach(function (input) {

                input.addEventListener('change', function () {

                    summaryLayanan.textContent = this.value;

                });

            });


            // ========================================
            // TANGGAL
            // ========================================

            const tanggalInput =
                document.querySelector('input[name="tanggal"]');

            const summaryTanggal =
                document.getElementById('summaryTanggal');

            if (tanggalInput) {

                tanggalInput.addEventListener('change', function () {

                    if (this.value) {

                        const tanggal =
                            new Date(this.value + 'T00:00:00');

                        summaryTanggal.textContent =
                            tanggal.toLocaleDateString(
                                'id-ID',
                                {
                                    day: 'numeric',
                                    month: 'long',
                                    year: 'numeric'
                                }
                            );

                    } else {

                        summaryTanggal.textContent =
                            'Belum dipilih';

                    }

                });

            }


            // ========================================
            // JAM
            // ========================================

            const jamInputs =
                document.querySelectorAll('input[name="jam"]');

            const summaryJam =
                document.getElementById('summaryJam');

            jamInputs.forEach(function (input) {

                input.addEventListener('change', function () {

                    summaryJam.textContent =
                        this.value;

                });

            });


            // ========================================
            // PEMBAYARAN
            // ========================================

            const pembayaranInputs =
                document.querySelectorAll(
                    'input[name="metode_pembayaran"]'
                );

            const summaryPembayaran =
                document.getElementById('summaryPembayaran');

            const qrisImageWrapper =
                document.getElementById('qrisImageWrapper');


            function updatePembayaran() {

                const selected =
                    document.querySelector(
                        'input[name="metode_pembayaran"]:checked'
                    );

                if (!selected) {
                    return;
                }

                summaryPembayaran.textContent =
                    selected.value;


                if (selected.value === 'QRIS') {

                    qrisImageWrapper.classList.remove('hidden');

                } else {

                    qrisImageWrapper.classList.add('hidden');

                }

            }


            pembayaranInputs.forEach(function (input) {

                input.addEventListener(
                    'change',
                    updatePembayaran
                );

            });


            // Jalankan saat halaman pertama kali dibuka
            updatePembayaran();


            // ========================================
            // TANGGAL LAMA SETELAH VALIDASI GAGAL
            // ========================================

            if (tanggalInput && tanggalInput.value) {

                const tanggal =
                    new Date(
                        tanggalInput.value + 'T00:00:00'
                    );

                summaryTanggal.textContent =
                    tanggal.toLocaleDateString(
                        'id-ID',
                        {
                            day: 'numeric',
                            month: 'long',
                            year: 'numeric'
                        }
                    );

            }


            // ========================================
            // JAM LAMA SETELAH VALIDASI GAGAL
            // ========================================

            const selectedJam =
                document.querySelector(
                    'input[name="jam"]:checked'
                );

            if (selectedJam) {

                summaryJam.textContent =
                    selectedJam.value;

            }

        });

    </script>

</body>

</html>