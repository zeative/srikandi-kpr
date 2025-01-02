<x-dashboard title="Minta Pengajuan" class="max-sm:!p-0">
    <section class="flex flex-col max-w-3xl mx-auto bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-custom to-custom py-4 px-6">
            <div class="flex flex-col gap-4">
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-white capitalize">{{ $ketersediaan['type'] }}</h1>
                </div>
            </div>
        </div>

        <div class="rounded-b-xl overflow-hidden">
            <img class="h-full w-full aspect-square border object-cover object-bottom"
                src="/storage/{{ $ketersediaan['image'] }}" alt="blog">
        </div>

        <div class="px-6">
            <div class="relative flex flex-col gap-7 py-6">
                <div class="flex flex-col gap-2">
                    <h1 class="font-bold text-2xl  text-custom leading-relaxed">RP. {{ $ketersediaan['price'] }}</h1>
                    <h1 class="font-bold text-2xl leading-relaxed">{{ $ketersediaan['title'] }}</h1>
                    <p>Stok <span class="font-bold">{{ $ketersediaan['stock'] }}</span></p>
                </div>
                <div class="flex flex-col gap-7">
                    <div id="input-container" class="flex flex-col gap-6">
                        <div class="form-control w-full">
                            <div class="label font-bold">
                                <h1 class="label-text text-base capitalize">
                                    <strong class="mr-2 text-custom">— Deskripsi</strong>
                                </h1>
                            </div>
                            <p class="text-gray-500 prose">
                                {{ $ketersediaan['description'] }}
                            </p>
                        </div>

                        <div class="form-control w-full">
                            <div class="label font-bold">
                                <h1 class="label-text text-base capitalize">
                                    <strong class="mr-2 text-custom">— Alamat</strong>
                                </h1>
                            </div>
                            <p class="text-gray-500 prose">
                                {{ $ketersediaan['alamat'] ? $ketersediaan['alamat'] : 'W64P+Q6J, Baon Suruan, Kedungsari, Kec. Singorojo, Kabupaten Kendal, Jawa Tengah 51382' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-dashboard>
<script>
    console.log(@json($ketersediaan))
</script>
