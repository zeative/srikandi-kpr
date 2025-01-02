@php
    $LIST_CATEGORY = ['karyawan', 'wirausaha'];
@endphp

<x-dashboard title="Minta Pengajuan" class="max-sm:!p-0">
    <section class="flex flex-col gap-7 max-w-4xl mx-auto bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-custom to-custom p-6">
            <div class="flex flex-col gap-4">
                <div class="flex items-center gap-3">
                    <span class="bg-white/20 p-2 rounded text-white">#</span>
                    <h1 class="text-2xl font-bold text-white">Preview Pengajuan KPR</h1>
                </div>
                <div class="bg-white/10 rounded p-4">
                    <p class="text-white/90">
                        Lihat tata cara melakukan registrasi yang benar di
                        <a href="/pengajuan/cara" target="_blank" target="_blank"
                            class="cursor-pointer font-medium text-white underline ml-1 hover:text-blue-200 transition-colors">
                            bagian sini
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <div class="px-6">
            <div class="flex flex-col gap-3 {{ $pengajuans->count() == 0 ? 'hidden' : '' }}">
                @role('nasabah')
                    <div class="flex flex-col gap-3">
                        <div
                            class="bg-gradient-to-r from-amber-50 to-yellow-50 border border-yellow-200 p-4 rounded {{ $pengajuans['note'] ? '' : 'hidden' }}">
                            <div class="flex gap-3">
                                <svg class="w-5 h-5 text-custom flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <h1 class="text-yellow-800">{{ $pengajuans['note'] }}
                                </h1>
                            </div>
                        </div>
                        <div
                            class="bg-gradient-to-r from-green-50 to-teal-50 border border-teal-200 p-4 rounded {{ $pengajuans['note'] ? 'hidden' : '' }}">
                            <div class="flex gap-3">
                                <h1 class="text-yellow-800">
                                    Terima kasih telah mengajukan permohonan Anda. Pengajuan Anda telah kami terima dan akan
                                    diproses oleh tim kami. Mohon menunggu hingga 18 - 40 hari untuk proses pemeriksaan dan
                                    validasi. Kami akan menghubungi Anda. Jika diperlukan atau saat ada pembaruan status
                                    pengajuan.
                                    Terima kasih atas kesabaran dan kepercayaan Anda!
                                </h1>
                            </div>
                        </div>
                    </div>
                @endrole

                @role('admin')
                    <form action="{{ route('pengajuan.update', $pengajuans->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="flex flex-col gap-5">
                            <h1 class="text-xl font-bold"># Admin Area</h1>
                            <div class="flex flex-col gap-3">
                                <h1>&mdash; Status saat ini <span
                                        class="font-semibold uppercase">{{ $pengajuans['status'] }}</span>
                                </h1>
                                <div class="flex items-center gap-3">
                                    <select name="status" class="select uppercase select-bordered w-full max-w-xs">
                                        <option value="{{ $pengajuans['status'] }}" disabled selected>
                                            {{ $pengajuans['status'] }}</option>
                                        <option value="pending">pending</option>
                                        <option value="approved">approved</option>
                                        <option value="rejected">rejected</option>
                                        <option value="returned">returned</option>
                                    </select>
                                </div>
                            </div>
                            <div class="flex flex-col gap-3">
                                <h1>&mdash; Beri review untuk pengajuan ini</h1>
                                <div class="flex items-center gap-3">
                                    <textarea name="note" class="textarea textarea-bordered max-w-sm w-full" placeholder="........">{{ $pengajuans['note'] }}</textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-sm rounded bg-custom text-white max-w-sm">Submit
                                Perubahan</button>
                        </div>
                    </form>
                @endrole
            </div>
            <div id="blocking-pengajuan" class="relative flex flex-col gap-7 py-6">
                <div id="bg-blocking-pengajuan" class="absolute w-full h-full"></div>
                <div class="flex flex-col gap-3">
                    <label class="text-gray-700 font-medium">Pilih Kategori</label>
                    <div class="flex flex-col gap-2">
                        <select id="category" disabled
                            class="select select-bordered bg-white w-full max-w-xs capitalize hover:border-blue-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors">
                            <option value="{{ $pengajuans['type'] }}" selected disabled>
                                {{ $pengajuans['type'] }}
                            </option>
                        </select>
                        @error('category')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="flex flex-col gap-7">
                    <h1 class="font-medium text-gray-800 flex items-center gap-2">
                        <span class="w-6 h-px bg-gray-300"></span>
                        Kategori <span id="options"
                            class="font-bold text-custom capitalize">{{ $pengajuans['type'] }}</span>
                    </h1>
                    <div id="input-container" class="flex flex-col gap-6">
                        @foreach ($pengajuans['inputs'] as $i => $input)
                            <div class="form-control w-full">
                                <div class="label max-w-md">
                                    <h1 class="label-text text-base capitalize">
                                        <strong
                                            class="mr-2 text-custom">{{ $i + 1 }}.</strong>{{ $input['item'] }}
                                    </h1>
                                </div>
                                <div class="preview-container flex flex-wrap gap-2 my-3">
                                    @if ($input['media']->isEmpty())
                                        <div>
                                            <h1 class="italic text-gray-400">Tidak menyertakan dokumen apapun.</h1>
                                        </div>
                                    @else
                                        @foreach ($input['media'] as $i => $media)
                                            <div class="relative cursor-pointer">
                                                <img class="w-16 h-16 object-cover rounded"
                                                    onclick="{{ '_' . $media['id'] . $i }}.showModal()"
                                                    src="{{ asset('storage/' . $media['url']) }}">
                                            </div>
                                            <dialog id="{{ '_' . $media['id'] . $i }}" class="modal">
                                                <div class="modal-box">
                                                    <h3 class="text-lg font-bold">{{ $input['item'] }}</h3>
                                                    <img src="{{ asset('storage/' . $media['url']) }}"
                                                        onclick="{{ '_' . $media['id'] . $i }}.showModal()"
                                                        class="rounded border my-4" alt="">
                                                    <div class="modal-action">
                                                        <form method="dialog">
                                                            <button
                                                                class="btn btn-sm btn-error text-white">Tutup</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </dialog>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="pt-4">
                    <button type="submit"
                        class="btn bg-gradient-to-r rounded from-custom to-custom border-0 text-white hover:from-blue-700 hover:to-indigo-700 btn-md max-w-md transition-all duration-300">
                        Submit Pengajuan
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </section>
</x-dashboard>
