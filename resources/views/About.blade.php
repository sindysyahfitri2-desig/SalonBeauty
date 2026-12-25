@include('Header')

<section class="bg-orange-50 py-16 px-6">

    <div class="max-w-5xl mx-auto">

        <!-- ===================================== -->
        <!-- ABOUT UTAMA -->
        <!-- ===================================== -->

        <div class="grid md:grid-cols-2 gap-10 items-center">

            <!-- FOTO -->
            <div class="relative h-[550px]">

                <div class="absolute inset-0 bg-white rounded-[2rem]
                            shadow-lg overflow-hidden">
                    <img
                        src="{{ asset('asset/images/menipadi.jpg') }}"alt="ManiPedi Bliss"class="w-full h-full object-cover">
                </div>

                <!-- Label kecil -->
                <div class="absolute bottom-5 left-5
                            bg-white/90 backdrop-blur-md
                            px-5 py-3 rounded-2xl shadow-lg">
                    <p class="text-xs text-gray-400">
                        Beauty & Care
                    </p>
                    <p class="font-bold text-orange-600">
                        ManiPedi Bliss
                    </p>
                </div>
            </div>

            <!-- DESKRIPSI DI SAMPING FOTO -->
            <div>
                <p class="text-orange-500 font-semibold text-sm
                          uppercase tracking-widest">
                    Tentang Kami
                </p>
                <h1 class="text-3xl md:text-4xl font-bold
                           text-gray-800 mt-2 leading-tight">
                    Cantik Dimulai dari
                    <span class="text-orange-500">
                        Perawatan Diri
                    </span>
                </h1>

                <p class="text-gray-500 text-sm mt-4 leading-relaxed">
                    <strong class="text-gray-700">
                        ManiPedi Bliss
                    </strong>
                    adalah salon yang hadir untuk memberikan
                    pengalaman perawatan kuku yang nyaman, bersih,
                    dan berkualitas.

                </p>

                <p class="text-gray-500 text-sm mt-4 leading-relaxed">

                    Kami percaya bahwa merawat diri bukan hanya
                    tentang penampilan, tetapi juga tentang
                    meningkatkan rasa percaya diri dan memberikan
                    waktu untuk memanjakan diri.

                </p>


                <!-- PEMILIK -->

                <div class="mt-6 bg-white rounded-2xl p-4
                            shadow-sm border border-orange-100">

                    <div class="flex items-center gap-4">

                        <div class="w-12 h-12 rounded-full
                                    bg-orange-100
                                    flex items-center justify-center
                                    text-orange-600 text-xl">

                            👩🏻

                        </div>

                        <div>

                            <p class="text-xs text-gray-400">
                                Pemilik & Founder
                            </p>

                            <h3 class="font-bold text-gray-800">
                                Nindy
                            </h3>

                            <p class="text-xs text-gray-500">
                                Manajemen Informatika
                            </p>

                        </div>

                    </div>

                </div>


                <!-- TAG -->

                <div class="flex flex-wrap gap-2 mt-5">

                    <span class="px-3 py-1.5
                                 bg-orange-100
                                 text-orange-600
                                 rounded-full
                                 text-xs font-semibold">

                        ✨ Perawatan Berkualitas

                    </span>

                    <span class="px-3 py-1.5
                                 bg-orange-100
                                 text-orange-600
                                 rounded-full
                                 text-xs font-semibold">

                        💅 Nail Care

                    </span>

                    <span class="px-3 py-1.5
                                 bg-orange-100
                                 text-orange-600
                                 rounded-full
                                 text-xs font-semibold">

                        🤍 Nyaman & Bersih

                    </span>

                </div>

            </div>

        </div>


        <!-- ===================================== -->
        <!-- BAGIAN BAWAH -->
        <!-- ===================================== -->

        <div class="grid sm:grid-cols-3 gap-4 mt-12">

            <!-- CARD 1 -->

            <div class="bg-white rounded-2xl p-5
                        border border-orange-100
                        shadow-sm">

                <div class="w-10 h-10 rounded-xl
                            bg-orange-100
                            flex items-center justify-center
                            text-orange-500 mb-3">

                    💅

                </div>

                <h3 class="font-bold text-gray-800">
                    Nail Care
                </h3>

                <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                    Perawatan kuku yang membuat kamu
                    tampil lebih cantik dan percaya diri.
                </p>

            </div>


            <!-- CARD 2 -->

            <div class="bg-white rounded-2xl p-5
                        border border-orange-100
                        shadow-sm">

                <div class="w-10 h-10 rounded-xl
                            bg-orange-100
                            flex items-center justify-center
                            text-orange-500 mb-3">

                    ✨

                </div>

                <h3 class="font-bold text-gray-800">
                    Nyaman
                </h3>

                <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                    Suasana salon yang nyaman untuk
                    menikmati waktu perawatanmu.
                </p>

            </div>


            <!-- CARD 3 -->

            <div class="bg-white rounded-2xl p-5
                        border border-orange-100
                        shadow-sm">

                <div class="w-10 h-10 rounded-xl
                            bg-orange-100
                            flex items-center justify-center
                            text-orange-500 mb-3">

                    🤍

                </div>

                <h3 class="font-bold text-gray-800">
                    Kepuasan
                </h3>

                <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                    Memberikan pelayanan terbaik untuk
                    setiap pelanggan ManiPedi Bliss.
                </p>

            </div>

        </div>


        <!-- QUOTE -->

        <div class="mt-10 text-center">

            <p class="text-lg md:text-xl font-semibold
                      text-gray-700">

                “Rawat dirimu, cintai dirimu,
                dan biarkan kecantikanmu bersinar.”

            </p>

            <p class="text-orange-500 text-sm font-semibold mt-2">
                — ManiPedi Bliss
            </p>

        </div>

    </div>

</section>

@include('Footer')