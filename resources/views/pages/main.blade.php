@php
    $LIST_VIDEO = ['/property/v3.mp4', '/property/v1.mp4', '/property/v2.mp4', '/property/v4.mp4'];
@endphp

<x-layouts title="">
    <nav class="fixed w-full bg-white/95 backdrop-blur-sm z-50 border-b border-gray-300">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="flex items-center gap-2">
                        <img data-aos="fade-up" src="/assets/meta/icons.png" alt="Mandiri Logo" class="h-10">
                        <span class="font-bold text-xl">Srikandi <span class="text-custom">KPR</span></span>
                    </a>
                </div>
                <div class="hidden md:flex items-center mx-auto gap-8">
                    <a href="/#solusi" class="text-gray-600 hover:text-custom transition-colors">Solusi</a>
                    <a href="/#media-sosial" class="text-gray-600 hover:text-custom transition-colors">Media Sosial</a>
                    <a href="/#kontak" class="text-gray-600 hover:text-custom transition-colors">Kontak</a>
                </div>
                <div class="hidden md:flex items-center gap-4">
                    <a href="/auth/signin"
                        class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-custom transition-colors">Masuk</a>
                    <a href="/auth/signup"
                        class="px-4 py-2 text-sm font-medium text-white bg-custom rounded hover:bg-blue-700 transition-colors">Daftar</a>
                </div>
                <div class="md:hidden dropdown dropdown-left dropdown-bottom">
                    <div tabindex="0" role="button" class="btn btn-ghost btn-circle">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h7" />
                        </svg>
                    </div>
                    <ul tabindex="0"
                        class="menu menu-sm dropdown-content bg-base-100 rounded-lg z-[1] mt-3 w-52 p-2 shadow-xl">
                        <li>

                            <a href="/#solusi" class="text-gray-600 hover:text-custom transition-colors">Solusi</a>
                            <a href="/#media-sosial" class="text-gray-600 hover:text-custom transition-colors">Media
                                Sosial</a>
                        </li>
                        <li>
                            <a href="/#kontak" class="text-gray-600 hover:text-custom transition-colors">Kontak</a>
                        </li>
                        <hr class="my-6 border-gray-200">
                        <li>
                            <a href="/auth/signin"
                                class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-custom transition-colors">Masuk</a>
                        </li>
                        <li>
                            <a href="/auth/signup"
                                class="px-4 py-2 text-sm font-medium text-white bg-custom rounded hover:bg-blue-700 transition-colors">Daftar</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <section class="pt-24 pb-16">
        <div class="container mx-auto py-8 px-4 md:px-12">
            <div class="grid lg:grid-cols-2 gap-8 items-centers">
                <div class="flex flex-col gap-y-10">
                    <h1 data-aos="fade-right" class="text-4xl md:text-5xl lg:text-6xl font-black uppercase">
                        <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-black via-black to-black/10">Perumahan</span><br><span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-orange-500 via-yellow-400 to-orange-500 md:!text-5xl">Grand
                            Astana Graha</span>
                    </h1>
                    <img data-aos="fade-up" src="/property/p3.jpg" alt="Modern House"
                        class="rounded-2xl shadow-xl border w-full h-[550px] object-cover">
                    <div data-aos="fade-right" class="flex flex-col gap-y-12 mt-8">
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-gray-300 uppercase">
                            Wujudkan <br><span
                                class="text-transparent bg-clip-text bg-gradient-to-r from-orange-500 via-yellow-300 to-orange-500">RUMAH
                                IMPIAN!</span>
                        </h1>
                        <p class="text-lg md:text-2xl leading-relaxed text-gray-600">
                            Memberikan solusi pembiayaan terbaik untuk pembelian perumahan impian Anda,
                            dengan
                            suku bunga kompetitif dan proses yang cepat.
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <a href="/dashboard/pengajuan"
                                class="px-8 py-3 text-white bg-custom rounded hover:bg-blue-700 transition-colors shadow-lg shadow-custom/20">
                                Ajukan KPR
                            </a>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <div class="flex flex-col gap-8">
                        <img data-aos="fade-up" src="/property/p2.jpg" alt="Modern House"
                            class="rounded-2xl shadow-xl border w-full h-[550px] object-cover">
                        <img data-aos="fade-up" src="/property/p5.jpg" alt="Modern House"
                            class="rounded-2xl shadow-xl border w-full h-[550px] object-cover">
                    </div>
                    <div class="absolute -bottom-6 sm:-left-6 bg-white border p-6 rounded shadow-lg max-w-xs">
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-custom/10 rounded">
                                <svg class="w-6 h-6 text-custom" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Suku Bunga Mulai</p>
                                <p class="text-xl font-bold text-gray-900">5.99%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="solusi" class="pt-24 pb-16 bg-white">
        <div class="container mx-auto py-8 px-4 md:px-12">
            <div data-aos="fade-up" class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-6">Solusi Srikandi KPR</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Pilihan solusi pembiayaan yang flexible untuk kebutuhan properti Anda
                </p>
            </div>
            <div class="grid lg:grid-cols-2 gap-12 mb-24">
                <div data-aos="fade-up" data-aos-delay="100"
                    class="bg-white rounded-lg border hover:shadow transition-shadow duration-300 overflow-hidden">
                    <div class="p-8">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 bg-custom/10 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-custom" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900">Srikandi KPR (New Booking)</h3>
                        </div>
                        <p class="text-gray-600 text-lg leading-relaxed">
                            Pembiayaan untuk pembelian rumah tinggal, apartemen, ruko, atau rukan baik baru maupun
                            second. Pembelian dapat dilakukan melalui developer ataupun non-developer.
                        </p>
                    </div>
                </div>
                <div data-aos="fade-up" data-aos-delay="200"
                    class="bg-white rounded-lg border hover:shadow transition-shadow duration-300 overflow-hidden">
                    <div class="p-8">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 bg-custom/10 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-custom" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900">Srikandi KPR Take Over</h3>
                        </div>
                        <p class="text-gray-600 text-lg leading-relaxed">
                            Pembiayaan untuk pengambilalihan kredit dari KPR bank lain, dengan maksimum limit kredit
                            sebesar outstanding (sisa pinjaman) terakhir di bank asal atau dengan tambahan limit kredit
                            baru sesuai perhitungan bank.
                        </p>
                    </div>
                </div>
                <div data-aos="fade-up" data-aos-delay="300"
                    class="bg-white rounded-lg border hover:shadow transition-shadow duration-300 overflow-hidden">
                    <div class="p-8">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 bg-custom/10 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-custom" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900">Srikandi KPR Top Up</h3>
                        </div>
                        <p class="text-gray-600 text-lg leading-relaxed">
                            Penambahan limit kredit untuk Srikandi KPR yang sudah berjalan minimal satu tahun, dengan
                            kolektibilitas (status pembayaran angsuran) berjalan lancar selama enam bulan terakhir.
                        </p>
                    </div>
                </div>
                <div data-aos="fade-up" data-aos-delay="400"
                    class="bg-gradient-to-br from-custom to-blue-800 rounded-2xl shadow-xl text-white overflow-hidden">
                    <div class="p-8">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold">Keuntungan</h3>
                        </div>
                        <ul class="space-y-4">
                            <li class="flex items-center gap-3">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Suku bunga kompetitif</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Proses cepat dan mudah sejak awal</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Uang muka mulai dari 0%</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Bisa diajukan secara joint income</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Jangka waktu pinjaman hingga 30 tahun untuk rumah atau 15 tahun untuk
                                    apartemen/ruko</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Kerja sama dengan ratusan developer dan broker terkemuka di seluruh
                                    Indonesia</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="media-sosial" class="text-gray-600 body-font mb-20">
        <div class="container mx-auto py-8 px-4 md:px-12">
            <div data-aos="fade-up" class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-6">Media Sosial Kami</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Akses berbagai informasi tentang Perumahan Grand Astana Graha dengan kemudahan teknologi melalui
                    media sosial kami.
                </p>
            </div>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(300px,1fr))] gap-4 mx-auto">
                @foreach ($LIST_VIDEO as $i => $item)
                    <div data-aos="fade-up" data-aos-delay="{{ $i + 1 . '00' }}"
                        class="border rounded-lg overflow-hidden">
                        <video muted autoplay loop
                            class="flex-shrink-0 my-auto w-full h-auto object-cover object-center sm:mb-0 mb-4"
                            src="{{ $item }}">
                    </div>
                @endforeach

            </div>
        </div>
    </section>

    <section data-aos="fade-up" class="py-16 bg-custom">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-6">Siap Wujudkan Rumah Impian?</h2>
            <p class="text-blue-100 mb-8 max-w-2xl mx-auto">
                Konsultasikan kebutuhan KPR Anda dengan tim kami dan dapatkan penawaran terbaik
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="/dashboard/pengajuan"
                    class="px-8 py-3 bg-white text-custom rounded hover:bg-gray-100 transition-colors">
                    Ajukan Sekarang
                </a>
                <a href="https://wa.me/6281326676205"
                    class="px-8 py-3 text-white border border-white rounded hover:bg-blue-700 transition-colors">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </section>

    <footer id="kontak" data-aos="fade-up" class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div>
                    <h1 class="text-xl mb-3">+62 8132 6676 205</h1>
                    <p class="text-gray-400 mb-2">
                        PT Srikandi Jaya Properti
                    </p>
                    <p>
                        W64P+Q6J, Baon Suruan, Kedungsari, Kec. Singorojo, Kabupaten Kendal, Jawa Tengah 51382
                    </p>
                </div>
                <div></div>
                <div>
                    <h3 class="font-bold mb-4">Layanan</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="https://wa.me/6281326676205"
                                class="text-gray-400 hover:text-white transition-colors">
                                WhatsApp
                            </a>
                        </li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Cabang</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">ATM</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold mb-4">Tentang Kami</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Profil
                                Perusahaan</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Karir</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Berita</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Investor
                                Relations</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-12 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="text-gray-400 text-sm">
                        © 2024 PT Srikandi Jaya Properti. Hak Cipta Dilindungi.
                    </div>
                    <div class="flex gap-6">
                        <a href="https://www.instagram.com/srikandijayaproperty/"
                            class="text-gray-400 hover:text-white transition-colors">
                            <span class="sr-only">Instagram</span>
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <span class="sr-only">Twitter</span>
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M23.44 4.83c-.8.37-1.5.38-2.22.02.93-.56.98-.96 1.32-2.02-.88.52-1.86.9-2.9 1.1-.82-.88-2-1.43-3.3-1.43-2.5 0-4.55 2.04-4.55 4.54 0 .36.03.7.1 1.04-3.77-.2-7.12-2-9.36-4.75-.4.67-.6 1.45-.6 2.3 0 1.56.8 2.95 2 3.77-.74-.03-1.44-.23-2.05-.58v.06c0 2.2 1.56 4.03 3.64 4.44-.67.2-1.37.2-2.06.08.58 1.8 2.26 3.12 4.25 3.16C5.78 18.1 3.37 18.74 1 18.46c2 1.3 4.4 2.04 6.97 2.04 8.35 0 12.92-6.92 12.92-12.93 0-.2 0-.4-.02-.6.9-.63 1.96-1.22 2.56-2.14z" />
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <span class="sr-only">YouTube</span>
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</x-layouts>
