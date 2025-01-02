@php
    $LIST_CARA = [
        ['title' => 'Mempersiapkan perlengkapan dokumen', 'desc' => 'Menglengkapi dokumen sesuai dengan aturan yang sudah ditetapkan, biasanya Anda akan diberikan selembar kertas yang berisi list permintaan dokumen yang harus ada saat pengajuan'],
        ['title' => 'Melakukan Scanning Pada dokumen', 'desc' => 'Anda wajib melakukan scanning pada dokumen yang bisa dilakukan melalui aplikasi (CamScanner) atau semacamnya. Dengan tujuan untuk memperjelas dokumen yang diupload'],
        ['title' => 'Membuka halaman pengajuan', 'desc' => 'Kunjungi halaman pengajuan disini (https://srigag.my.id/dashboard/pengajuan) Anda akan di arahkan untuk mendaftar akun terlebih dahulu lalu masuk menggunakan akun yang sudah ada sebelum melakukan pengajuan'],
        ['title' => 'Mengisi Pengajuan dengan lengkap', 'desc' => 'Anda wajib mengisi semua isian formulir dengan meng-upload file yang diminta'],
        ['title' => 'Cek Formulir Pengajuan', 'desc' => 'Cek semua isian pastikan tidak ada yang keliru sebelum di submit. Catatan: Ketika anda sudah melakukan submit namun ada kekeliruan lalu anda mengubah pengajuan, maka status pengajuan Anda akan dirubah menjadi "PENDING" lalu urutan pengajuan anda akan turun yang akan membuat proses verifikasi oleh admin semakin lama'],
        ['title' => 'Melakukan submit', 'desc' => 'Tekan tombol "Submit Pengajuan" untuk melakukan submit pada formulir. Anda akan dihubungi sewaktu-waktu apabila terjadi persetujuan atau kesalahan yang mengharuskan Anda untuk merubah data pengajuan'],
    ];
@endphp

<x-dashboard title="Minta Pengajuan" class="max-sm:!p-0" hideNavbar hideSidebar>
    <section class="flex flex-col gap-7 max-w-3xl mx-auto bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-custom to-custom p-6">
            <div class="flex flex-col gap-4">
                <div class="flex items-center gap-3">
                    <span class="bg-white/20 p-2 rounded text-white">#</span>
                    <h1 class="text-2xl font-bold text-white">Cara Pengajuan KPR</h1>
                </div>
            </div>
        </div>

        <div class="px-6">
            <div class="flex flex-col gap-3">
                <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border border-yellow-200 p-4 rounded">
                    <div class="flex gap-3">
                        <svg class="w-5 h-5 text-custom flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <h1 class="text-yellow-800">
                            Tetap konsultasikan kepada ahli untuk mengetahui cara yang paling efektif supaya mengurangi
                            terjadinya kesalahan pada proses pengajuan.
                        </h1>
                    </div>
                </div>
            </div>
            <div class="relative flex flex-col gap-7 py-6">
                <div class="flex flex-col gap-7">
                    <div id="input-container" class="flex flex-col gap-6">
                        @foreach ($LIST_CARA as $i => $item)
                            <div class="form-control w-full">
                                <div class="label font-bold">
                                    <h1 class="label-text text-base capitalize">
                                        <strong
                                            class="mr-2 text-custom">{{ $i + 1 }}.</strong>{{ $item['title'] }}
                                    </h1>
                                </div>
                                <p class="text-gray-500">{{ $item['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-dashboard>
