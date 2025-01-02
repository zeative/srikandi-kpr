@php
    $LIST_CATEGORY = ['karyawan', 'wirausaha'];
@endphp

<x-dashboard title="Minta Pengajuan" class="max-sm:!p-0">
    <form action="{{ route('pengajuan.submit') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <section class="flex flex-col gap-7 max-w-4xl mx-auto bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-custom to-custom p-6">
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-3">
                        <span class="bg-white/20 p-2 rounded text-white">#</span>
                        <h1 class="text-2xl font-bold text-white">Pengajuan KPR</h1>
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
                <div class="flex flex-col gap-3 {{ $pengajuans->count() == 0 ? 'hidden' : '' }}">
                    <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border border-yellow-200 p-4 rounded">
                        <div class="flex gap-3">
                            <svg class="w-5 h-5 text-custom flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <h1 class="text-yellow-800">
                                Anda sudah mengajukan pengajuan sebanyak <strong>{{ $pengajuans->count() }}
                                    kali</strong>
                                sebelumnya. Bank hanya memperbolehkan besaran cicilan maksimal 30% dari penghasilan
                                bulanan.
                                Anda perlu menghitung kemampuan membayar cicilan rumah
                                <strong>ke-{{ $pengajuans->count() + 1 }}</strong> bersama dengan cicilan rumah
                                sebelumnya yang
                                masih berjalan.
                            </h1>
                        </div>
                    </div>
                    <div class="bg-blue-50 border border-blue-200 rounded px-3 py-1.5 w-fit">
                        <label class="label cursor-pointer flex items-center gap-3">
                            <input id="confirm-pengajuan" type="checkbox" class="checkbox checkbox-info checkbox-sm" />
                            <span class="label-text text-blue-900 font-medium">Tetap Ajukan</span>
                        </label>
                    </div>
                </div>
                <div id="blocking-pengajuan" class="relative flex flex-col gap-7 py-6">
                    <div id="bg-blocking-pengajuan" class="absolute w-full h-full"></div>
                    <div class="flex flex-col gap-3">
                        <label class="text-gray-700 font-medium">Pilih Kategori</label>
                        <div class="flex flex-col gap-2">
                            <select id="category" name="category"
                                class="select select-bordered bg-white w-full max-w-xs capitalize hover:border-blue-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors">
                                @foreach ($LIST_CATEGORY as $category)
                                    <option value="{{ $category }}"
                                        {{ old('category') == $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="flex flex-col gap-7">
                        <h1 class="font-medium text-gray-800 flex items-center gap-2">
                            <span class="w-6 h-px bg-gray-300"></span>
                            Kategori <span id="options" class="font-bold text-custom capitalize"></span>
                        </h1>
                        <div id="input-container" class="flex flex-col gap-6"></div>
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
    </form>
</x-dashboard>

<script>
    const container = document.getElementById('input-container');
    const category = document.getElementById('category');
    const options = document.getElementById('options');
    const confirmPengajuan = document.getElementById('confirm-pengajuan');
    const blockingPengajuan = document.getElementById('blocking-pengajuan');
    const bgBlockingPengajuan = document.querySelector('#blocking-pengajuan > #bg-blocking-pengajuan');

    const data = @json($pengajuans);

    if (data.length) {
        blockingPengajuan.classList.add('opacity-20');
        bgBlockingPengajuan.classList.remove('hidden');
    } else {
        bgBlockingPengajuan.classList.add('hidden');
    }

    confirmPengajuan.addEventListener('change', (e) => {
        if (e.target.checked) {
            blockingPengajuan.classList.remove('opacity-20');
            bgBlockingPengajuan.classList.add('hidden');
        } else {
            blockingPengajuan.classList.add('opacity-20');
            bgBlockingPengajuan.classList.remove('hidden');
        }
    });

    const renderInputs = async (category) => {
        const res = await fetch('/json/inputs.json');
        const inputs = (await res.json())[category] || [];
        options.innerHTML = category;
        container.innerHTML = '';

        for (let index = 0; index < inputs.length; index++) {
            const inputItem = inputs[index];
            const uniqueId = `input_${category}_${index}`;

            const inputHTML = `
                <div class="form-control w-full">
                    <div class="label max-w-md">
                        <h1 class="label-text text-base capitalize">
                            <strong class="mr-2 text-custom">${index + 1}.</strong>${inputItem.item}
                        </h1>
                    </div>
                    <input type="hidden" name="inputs[${index}][item]" value="${inputItem.item}">
                    <div class="preview-container flex flex-wrap gap-2 my-3" id="preview-${uniqueId}"></div>
                    <input type="file" name="inputs[${index}][files][]" multiple accept="image/*"
                        id="${uniqueId}" 
                        class="file-input file-input-sm file-input-bordered w-full max-w-md preview-input"
                        required />
                </div>
            `;

            container.insertAdjacentHTML('beforeend', inputHTML);
        }

        attachFileInputListeners();
    };

    const displayImagePreview = (previewContainer, newFiles, existingFiles = []) => {
        previewContainer.innerHTML = '';
        const allFiles = [...existingFiles, ...Array.from(newFiles)];

        allFiles.forEach((file, index) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'relative';

            const imgElement = document.createElement('img');
            imgElement.className = 'w-16 h-16 object-cover rounded';
            if (typeof file === 'string') {
                imgElement.src = file;
            } else {
                const reader = new FileReader();
                reader.onload = (e) => {
                    imgElement.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }

            const deleteButton = document.createElement('button');
            deleteButton.className =
                'absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hover:bg-red-600';
            deleteButton.innerText = '×';
            deleteButton.type = 'button';
            deleteButton.addEventListener('click', () => {
                wrapper.remove();
                const dt = new DataTransfer();
                const input = previewContainer.nextElementSibling;
                const {
                    files
                } = input;
                for (let i = 0; i < allFiles.length; i++) {
                    if (i !== index && typeof allFiles[i] !== 'string') {
                        dt.items.add(allFiles[i]);
                    }
                }
                input.files = dt.files;
            });

            wrapper.appendChild(imgElement);
            wrapper.appendChild(deleteButton);
            previewContainer.appendChild(wrapper);
        });
    };

    const attachFileInputListeners = () => {
        document.querySelectorAll('.preview-input').forEach((input) => {
            input.addEventListener('change', (e) => {
                const previewContainer = e.target.previousElementSibling;
                const existingPreviews = Array.from(previewContainer.querySelectorAll('img'))
                    .map(img => img.src);
                displayImagePreview(previewContainer, e.target.files, existingPreviews);
                const dt = new DataTransfer();
                if (input.files) {
                    Array.from(input.files).forEach(file => {
                        dt.items.add(file);
                    });
                }
                Array.from(e.target.files).forEach(file => {
                    dt.items.add(file);
                });

                input.files = dt.files;
            });
        });
    };

    category.addEventListener('change', async (e) => {
        await renderInputs(e.target.value);
    });

    window.onload = async () => {
        await renderInputs(category.value);
    };
</script>
