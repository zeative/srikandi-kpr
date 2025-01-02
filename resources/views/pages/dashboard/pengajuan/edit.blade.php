@php
    $LIST_CATEGORY = ['karyawan', 'wirausaha'];
@endphp

<x-dashboard title="Perubahan Pengajuan KPR" class="max-sm:!p-0">
    <form action="{{ route('pengajuan.edit', $pengajuans['id']) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <section class="flex flex-col gap-7 max-w-4xl mx-auto bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-custom to-custom p-6">
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-3">
                        <span class="bg-white/20 p-2 rounded text-white">#</span>
                        <h1 class="text-2xl font-bold text-white">Perubahan Pengajuan KPR</h1>
                    </div>
                    <div class="bg-white/10 rounded p-4">
                        <p class="text-white/90">
                            Lihat tata cara melakukan registrasi yang benar di
                            <a href="/pengajuan/cara" target="_blank"
                                class="cursor-pointer font-medium text-white underline ml-1 hover:text-blue-200 transition-colors">
                                bagian sini
                            </a>
                        </p>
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
                                Dengan melakukan pengeditan pada pengajuan ini, urutan prioritas pengajuan Anda akan
                                disesuaikan
                                kembali. Hal ini dapat menyebabkan proses pemeriksaan oleh sistem atau admin menjadi
                                lebih lama.
                            </h1>
                        </div>
                    </div>
                    <div class="bg-blue-50 border border-blue-200 rounded px-3 py-1.5 w-fit">
                        <label class="label cursor-pointer flex items-center gap-3">
                            <input id="confirm-pengajuan" type="checkbox" class="checkbox checkbox-info checkbox-sm" />
                            <span class="label-text text-blue-900 font-medium">Tetap Edit</span>
                        </label>
                    </div>
                </div>
                <div id="blocking-pengajuan" class="relative flex flex-col gap-7 py-6">
                    <div id="bg-blocking-pengajuan" class="absolute w-full h-full"></div>
                    <div class="flex flex-col gap-3">
                        <label class="text-gray-700 font-medium">Pilih Kategori</label>
                        <div class="flex flex-col gap-2">
                            <h1 class="text-sm text-error">*Kategori tidak dapat di ganti. Silahkan buat pengajuan ulang
                                atau hubungi admin.</h1>
                            <select id="category" name="category"
                                class="select select-bordered bg-white w-full max-w-xs capitalize hover:border-blue-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors">
                                <option value="{{ $pengajuans['type'] }}" selected>
                                    {{ $pengajuans['type'] }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="flex flex-col gap-7">
                        <h1 class="font-medium text-gray-800 flex items-center gap-2">
                            <span class="w-6 h-px bg-gray-300"></span>
                            Kategori <span id="options"
                                class="font-bold text-custom capitalize">{{ $pengajuans['type'] }}</span>
                        </h1>
                        <div id="input-containers" class="flex flex-col gap-6">
                            @foreach ($pengajuans['inputs'] as $i => $item)
                                <div class="form-control w-full">
                                    <div class="label max-w-md">
                                        <h1 class="label-text text-base capitalize">
                                            <strong
                                                class="mr-2 text-custom">{{ $i + 1 }}.</strong>{{ $item['item'] }}
                                        </h1>
                                    </div>
                                    <div class="preview-container flex flex-wrap gap-2 my-3">
                                        @if ($item['media']->isEmpty())
                                            <div>
                                                <h1 class="italic text-gray-400">Tidak menyertakan dokumen apapun.</h1>
                                            </div>
                                        @else
                                            @foreach ($item['media'] as $j => $media)
                                                <div class="relative group">
                                                    <img class="w-16 h-16 object-cover rounded cursor-pointer"
                                                        onclick="{{ '_' . $media['id'] . $j }}.showModal()"
                                                        src="{{ asset('storage/' . $media['url']) }}">
                                                    <!-- Delete button -->
                                                    <button type="button"
                                                        class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-sm opacity-0 group-hover:opacity-100 transition-opacity"
                                                        onclick="deleteExistingMedia(this, {{ $media['id'] }})">
                                                        ×
                                                    </button>
                                                    <!-- Hidden input to track deleted media -->
                                                    <input type="hidden" name="deleted_media[]"
                                                        class="deleted-media-input" value="">
                                                </div>
                                                <dialog id="{{ '_' . $media['id'] . $j }}" class="modal">
                                                    <div class="modal-box">
                                                        <h3 class="text-lg font-bold">{{ $item['item'] }}</h3>
                                                        <img src="{{ asset('storage/' . $media['url']) }}"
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

                                    <div class="upload-section">
                                        <input type="file" name="files_{{ $item['id'] }}[]" multiple
                                            accept="image/*"
                                            class="file-input file-input-sm file-input-bordered w-full max-w-md preview-input"
                                            data-preview-container="new-preview-{{ $item['id'] }}" />
                                        <div id="new-preview-{{ $item['id'] }}"
                                            class="new-files-preview flex flex-wrap gap-2 mt-3"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="pt-4">
                        <button type="submit"
                            class="btn bg-gradient-to-r rounded from-custom to-custom border-0 text-white hover:from-blue-700 hover:to-indigo-700 btn-md max-w-md transition-all duration-300">
                            Ubah Pengajuan
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </form>
</x-dashboard>

<script>
    const confirmPengajuan = document.getElementById('confirm-pengajuan');
    const blockingPengajuan = document.getElementById('blocking-pengajuan');
    const bgBlockingPengajuan = document.querySelector('#blocking-pengajuan > #bg-blocking-pengajuan');

    blockingPengajuan.classList.add('opacity-20');
    bgBlockingPengajuan.classList.remove('hidden');

    confirmPengajuan.addEventListener('change', (e) => {
        if (e.target.checked) {
            blockingPengajuan.classList.remove('opacity-20');
            bgBlockingPengajuan.classList.add('hidden');
        } else {
            blockingPengajuan.classList.add('opacity-20');
            bgBlockingPengajuan.classList.remove('hidden');
        }
    });

    function deleteExistingMedia(button, mediaId) {
        const hiddenInput = button.parentElement.querySelector('.deleted-media-input');
        hiddenInput.value = mediaId;
        button.parentElement.style.display = 'none';
    }
    document.querySelectorAll('.preview-input').forEach(input => {
        input.addEventListener('change', function(e) {
            const previewContainer = document.getElementById(this.dataset.previewContainer);
            const files = Array.from(e.target.files);

            files.forEach(file => {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const previewDiv = document.createElement('div');
                    previewDiv.className = 'relative group';

                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'w-16 h-16 object-cover rounded';
                    const deleteBtn = document.createElement('button');
                    deleteBtn.type = 'button';
                    deleteBtn.className =
                        'absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-sm opacity-0 group-hover:opacity-100 transition-opacity';
                    deleteBtn.textContent = '×';
                    deleteBtn.onclick = function() {
                        previewDiv.remove();
                        const dt = new DataTransfer();
                        const input = this.closest('.upload-section').querySelector(
                            '.preview-input');
                        const {
                            files
                        } = input;

                        for (let i = 0; i < files.length; i++) {
                            const file = files[i];
                            if (file !== files[i]) {
                                dt.items.add(file);
                            }
                        }

                        input.files = dt.files;
                    };

                    previewDiv.appendChild(img);
                    previewDiv.appendChild(deleteBtn);
                    previewContainer.appendChild(previewDiv);
                }

                reader.readAsDataURL(file);
            });
        });
    });
</script>
