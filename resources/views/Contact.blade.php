@include('Header')

    <!-- HERO -->

    <section class="relative overflow-hidden">

        <div class="absolute -top-20 -right-20
                    w-72 h-72
                    bg-orange-200/40
                    rounded-full blur-3xl">
        </div>

        <div class="absolute bottom-0 -left-20
                    w-64 h-64
                    bg-orange-100/50
                    rounded-full blur-3xl">
        </div>


        <div class="relative max-w-7xl mx-auto
                    px-6 py-16">

            <div class="max-w-3xl">

                <p class="text-orange-500
                          font-semibold
                          uppercase tracking-widest
                          text-sm mb-3">

                    Hubungi Kami

                </p>


                <h1 class="text-4xl md:text-5xl
                           font-bold text-gray-900
                           leading-tight">

                    Ada yang ingin
                    <span class="text-orange-500">
                        kamu tanyakan?
                    </span>

                </h1>


                <p class="mt-5 text-gray-500
                          text-lg leading-relaxed">

                    Jangan ragu untuk menghubungi ManiPedi Bliss.
                    Kami siap membantu menjawab pertanyaan,
                    memberikan informasi layanan, dan membantu
                    kebutuhan appointment kamu.

                </p>

                <p> kami akan merespons secepat mungkin<br>
                Pantau whatshapmu yaaa.</p>

            </div>

        </div>

    </section>


    <!-- CONTENT -->

    <section class="max-w-7xl mx-auto
                    px-6 pb-20">

        <div class="grid lg:grid-cols-3 gap-8">


            <!-- INFO -->

            <div class="space-y-5">


                <div class="bg-white rounded-3xl
                            p-6 border border-orange-100
                            shadow-sm">

                    <div class="w-12 h-12
                                rounded-2xl
                                bg-orange-100
                                text-orange-500
                                flex items-center justify-center
                                mb-4">

                        <span class="text-2xl">📍</span>

                    </div>


                    <h3 class="font-bold text-lg">
                        Alamat
                    </h3>

                    <p class="text-gray-500 mt-2 text-sm leading-relaxed">

                        ManiPedi Bliss<br>
                        Jl. Kecantikan No. 12<br>
                        Medan, Indonesia

                    </p>

                </div>


                <div class="bg-white rounded-3xl
                            p-6 border border-orange-100
                            shadow-sm">

                    <div class="w-12 h-12
                                rounded-2xl
                                bg-orange-100
                                text-orange-500
                                flex items-center justify-center
                                mb-4">

                        <span class="text-2xl">📞</span>

                    </div>


                    <h3 class="font-bold text-lg">
                        Telepon
                    </h3>

                    <p class="text-gray-500 mt-2 text-sm">
                        0812-3456-7890
                    </p>

                </div>


                <div class="bg-white rounded-3xl
                            p-6 border border-orange-100
                            shadow-sm">

                    <div class="w-12 h-12
                                rounded-2xl
                                bg-orange-100
                                text-orange-500
                                flex items-center justify-center
                                mb-4">

                        <span class="text-2xl">✉️</span>

                    </div>


                    <h3 class="font-bold text-lg">
                        Email
                    </h3>

                    <p class="text-gray-500 mt-2 text-sm">
                        hello@manipedibliss.com
                    </p>

                </div>


                <div class="bg-orange-500
                            rounded-3xl
                            p-6 text-white">

                    <h3 class="font-bold text-lg">
                        Jam Operasional
                    </h3>

                    <div class="mt-4 space-y-2
                                text-sm text-orange-50">

                        <div class="flex justify-between">
                            <span>Senin - Sabtu</span>
                            <span class="font-semibold">
                                09:00 - 17:00
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span>Minggu</span>
                            <span class="font-semibold">
                                Tutup
                            </span>
                        </div>

                    </div>

                </div>

            </div>


            <!-- FORM -->

            <div class="lg:col-span-2">

                <div class="bg-white
                            rounded-[2rem]
                            p-7 md:p-10
                            border border-orange-100
                            shadow-[0_20px_50px_rgba(234,88,12,0.08)]">

                    <div class="mb-8">

                        <p class="text-orange-500
                                  font-semibold text-sm">

                            SEND MESSAGE

                        </p>

                        <h2 class="text-2xl
                                   font-bold mt-1">

                            Kirim Pesan

                        </h2>

                        <p class="text-gray-500
                                  text-sm mt-2">

                            Isi formulir berikut dan tim
                            ManiPedi Bliss akan segera
                            membaca pesan kamu.

                        </p>

                    </div>


                    <!-- SUCCESS -->

                    @if(session('success'))

                        <div class="mb-6
                                    rounded-2xl
                                    bg-green-50
                                    border border-green-200
                                    text-green-700
                                    px-5 py-4">

                            {{ session('success') }}

                        </div>

                    @endif


                    <!-- ERROR -->

                    @if($errors->any())

                        <div class="mb-6
                                    rounded-2xl
                                    bg-red-50
                                    border border-red-200
                                    text-red-600
                                    px-5 py-4">

                            <ul class="text-sm space-y-1">

                                @foreach($errors->all() as $error)

                                    <li>
                                        • {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>

                    @endif


                    <form
                        action="{{ route('contact.store') }}"
                        method="POST"
                        class="space-y-5">

                        @csrf


                        <div class="grid md:grid-cols-2 gap-5">

                            <!-- NAMA -->

                            <div>

                                <label class="block text-sm
                                              font-semibold
                                              mb-2">

                                    Nama

                                </label>

                                <input
                                    type="text"
                                    name="nama"
                                    value="{{ old('nama') }}"
                                    placeholder="Masukkan nama kamu"
                                    class="w-full rounded-xl
                                           border-gray-200
                                           focus:border-orange-500
                                           focus:ring-orange-500
                                           px-4 py-3">

                            </div>


                            <!-- EMAIL -->

                            <div>

                                <label class="block text-sm
                                              font-semibold
                                              mb-2">

                                    Email

                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="nama@email.com"
                                    class="w-full rounded-xl
                                           border-gray-200
                                           focus:border-orange-500
                                           focus:ring-orange-500
                                           px-4 py-3">

                            </div>

                        </div>


                        <!-- TELEPON -->

                        <div>

                            <label class="block text-sm
                                          font-semibold mb-2">

                                Nomor Telepon

                                <span class="text-gray-400 font-normal">
                                    (opsional)
                                </span>

                            </label>

                            <input
                                type="text"
                                name="no_telepon"
                                value="{{ old('no_telepon') }}"
                                placeholder="08xxxxxxxxxx"
                                class="w-full rounded-xl
                                       border-gray-200
                                       focus:border-orange-500
                                       focus:ring-orange-500
                                       px-4 py-3">

                        </div>


                        <!-- SUBJEK -->

                        <div>

                            <label class="block text-sm
                                          font-semibold mb-2">

                                Subjek

                            </label>

                            <input
                                type="text"
                                name="subjek"
                                value="{{ old('subjek') }}"
                                placeholder="Contoh: Pertanyaan layanan"
                                class="w-full rounded-xl
                                       border-gray-200
                                       focus:border-orange-500
                                       focus:ring-orange-500
                                       px-4 py-3">

                        </div>


                        <!-- PESAN -->

                        <div>

                            <label class="block text-sm
                                          font-semibold mb-2">

                                Pesan

                            </label>

                            <textarea
                                name="pesan"
                                rows="6"
                                placeholder="Tulis pesan kamu di sini..."
                                class="w-full rounded-xl
                                       border-gray-200
                                       focus:border-orange-500
                                       focus:ring-orange-500
                                       px-4 py-3">{{ old('pesan') }}</textarea>

                        </div>


                        <!-- BUTTON -->

                        <button
                            type="submit"
                            class="w-full
                                   bg-orange-500
                                   hover:bg-orange-600
                                   text-white
                                   font-semibold
                                   py-3.5
                                   rounded-xl
                                   transition
                                   shadow-lg
                                   shadow-orange-200">

                            Kirim Pesan

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </section>
@include('Footer')