@php
    $LIST_CATEGORY = ['karyawan', 'wirausaha'];
    $LIST_RUMAH = ['/property/p1.jpg', '/property/p2.jpg', '/property/p3.jpg', '/property/p4.jpg', '/property/p5.jpg'];
@endphp

<x-dashboard title="Ketersediaan Rumah">
    <section class="flex flex-col gap-7">
        <div class="flex flex-col gap-3">
            <div class="flex justify-between">
                <h1 class="text-xl font-bold"><span class="text-custom mr-1">#</span> Cek Ketersediaan Rumah</h1>
                @role('admin')
                    <h1 onclick="ketersediaan_tambah.showModal()" class="btn btn-sm bg-custom text-white">+ Tambah Data</h1>

                    <dialog id="ketersediaan_tambah" class="modal">
                        <div class="modal-box">
                            <h3 class="text-lg font-bold">Tambah Data</h3>
                            <form action="{{ route('ketersediaan.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="py-4">
                                    <div class="mb-4">
                                        <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                                        <input type="text" name="title" id="title" required
                                            class="input input-bordered w-full">
                                    </div>
                                    <div class="mb-4">
                                        <label for="description"
                                            class="block text-sm font-medium text-gray-700">Description</label>
                                        <textarea name="description" id="description" required class="textarea textarea-bordered w-full"></textarea>
                                    </div>
                                    <div class="mb-4">
                                        <label for="image" class="block text-sm font-medium text-gray-700">Image</label>
                                        <input type="file" name="image" id="image" accept="image/*" required
                                            class="file-input w-full">
                                    </div>
                                    <div class="mb-4">
                                        <label for="stock" class="block text-sm font-medium text-gray-700">Stock</label>
                                        <input type="number" name="stock" id="stock" required
                                            class="input input-bordered w-full">
                                    </div>
                                    <div class="mb-4">
                                        <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
                                        <input type="number" name="price" id="price" required
                                            class="input input-bordered w-full">
                                    </div>
                                    <div class="mb-4">
                                        <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                                        <input type="text" name="type" id="type" required
                                            class="input input-bordered w-full">
                                    </div>
                                    <div class="mb-4">
                                        <label for="address"
                                            class="block text-sm font-medium text-gray-700">Address</label>
                                        <input type="text" name="address" id="address" required
                                            class="input input-bordered w-full">
                                    </div>
                                </div>
                                <div class="modal-action">
                                    <button type="submit" class="btn btn-sm bg-custom text-white">Submit</button>
                                    <button type="button" class="btn btn-sm"
                                        onclick="document.getElementById('ketersediaan_tambah').close()">Close</button>
                                </div>
                            </form>
                        </div>
                    </dialog>
                @endrole
            </div>
            <div class="max-w-5xl">
                <p>Beberapa rumah yang tersedia di perumahan Grand Astana Graha</p>
                <p class="font-bold mt-2">W64P+Q6J, Baon Suruan, Kedungsari, Kec. Singorojo, Kabupaten Kendal, Jawa
                    Tengah 51382</p>
            </div>
        </div>

        <div class="flex flex-wrap -m-2">
            @foreach ($ketersediaan as $item)
                <div class="p-2 md:w-1/3">
                    <div class="h-full border-2 border-gray-200 border-opacity-60 rounded-lg overflow-hidden">
                        <img class="h-72 w-full object-cover object-center" src="{{ '/storage/' . $item['image'] }}"
                            alt="blog">
                        <div class="p-4">
                            <h2 class="tracking-widest text-xs title-font font-medium text-gray-400 mb-1">
                                {{ $item['type'] }}</h2>
                            <h1 class="title-font text-lg font-bold text-custom mb-3 line-clamp-2">
                                Rp {{ $item['price'] }}
                            </h1>
                            <p class="leading-relaxed mb-3 line-clamp-2">{{ $item['title'] }}</p>
                            <div class="flex items-center flex-wrap justify-between">
                                <a href="/dashboard/pengajuan/ketersediaan/{{ $item['id'] }}"
                                    class="text-indigo-500 inline-flex items-center md:mb-2 lg:mb-0">Lihat
                                    <svg class="w-4 h-4 ml-2" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12h14"></path>
                                        <path d="M12 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                                <span class="text-gray-400 inline-flex items-center leading-none text-sm">
                                    Stok <span class="ml-2 font-bold">{{ $item['stock'] }}</span>
                                </span>
                            </div>
                            @role('admin')
                            <div class="flex items-center gap-3">
                                <h1 onclick="delete_modal_{{ $item['id'] }}.showModal()"
                                    class="btn btn-sm mt-3 btn-error text-white">
                                    Hapus
                                </h1>
                                <dialog id="delete_modal_{{ $item['id'] }}" class="modal">
                                    <div class="modal-box">
                                        <h3 class="text-lg font-bold">Konfirmasi Penghapusan Data</h3>
                                        <p class="py-4 text-red-500">Apakah Anda Yakin Untuk Melakuakan Hal Ini?</p>
                                        <div class="modal-action w-full">
                                            <form method="POST"
                                                action="{{ route('ketersediaan.destroy', $item['id']) }}">
                                                @csrf
                                                @method('delete')

                                                <button type="submit"
                                                    class="btn btn-sm !text-white btn-warning ml-auto">Sangat
                                                    Yakin</button>
                                            </form>
                                            <form method="dialog">
                                                <button class="btn btn-sm !text-white btn-error">Batalkan</button>
                                            </form>
                                        </div>
                                    </div>
                                </dialog>
                                <h1 onclick="edit_modal_{{ $item['id'] }}.showModal()"
                                    class="btn btn-sm mt-3 btn-info text-white">
                                    Edit
                                </h1>
                                <dialog id="edit_modal_{{ $item['id'] }}" class="modal">
                                    <div class="modal-box">
                                        <h3 class="text-lg font-bold">Edit Data</h3>
                                        <form action="{{ route('ketersediaan.update', $item['id']) }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="py-4">
                                                <div class="mb-4">
                                                    <label for="title"
                                                        class="block text-sm font-medium text-gray-700">Title</label>
                                                    <input type="text" name="title" id="title"
                                                        value="{{ $item['title'] }}" required
                                                        class="input input-bordered w-full">
                                                </div>
                                                <div class="mb-4">
                                                    <label for="description"
                                                        class="block text-sm font-medium text-gray-700">Description</label>
                                                    <textarea name="description" id="description" required class="textarea textarea-bordered w-full">{{ $item['description'] }}</textarea>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="image"
                                                        class="block text-sm font-medium text-gray-700">Image</label>
                                                    <input type="file" name="image" id="image"
                                                        accept="image/*" class="file-input w-full">
                                                </div>
                                                <div class="mb-4">
                                                    <label for="stock"
                                                        class="block text-sm font-medium text-gray-700">Stock</label>
                                                    <input type="number" name="stock" id="stock"
                                                        value="{{ $item['stock'] }}" required
                                                        class="input input-bordered w-full">
                                                </div>
                                                <div class="mb-4">
                                                    <label for="price"
                                                        class="block text-sm font-medium text-gray-700">Price</label>
                                                    <input type="number" name="price" id="price"
                                                        value="{{ $item['price'] }}" required
                                                        class="input input-bordered w-full">
                                                </div>
                                                <div class="mb-4">
                                                    <label for="type"
                                                        class="block text-sm font-medium text-gray-700">Type</label>
                                                    <input type="text" name="type" id="type"
                                                        value="{{ $item['type'] }}" required
                                                        class="input input-bordered w-full">
                                                </div>
                                                <div class="mb-4">
                                                    <label for="address"
                                                        class="block text-sm font-medium text-gray-700">Address</label>
                                                    <input type="text" name="address" id="address"
                                                        value="{{ $item['address'] }}" required
                                                        class="input input-bordered w-full">
                                                </div>
                                            </div>
                                            <div class="modal-action">
                                                <button type="submit"
                                                    class="btn btn-sm bg-custom text-white">Update</button>
                                                <button type="button" class="btn btn-sm"
                                                    onclick="edit_modal_{{ $item['id'] }}.close()">Close</button>
                                            </div>
                                        </form>
                                    </div>
                                </dialog>
                            </div>
                            @endrole
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-dashboard>
