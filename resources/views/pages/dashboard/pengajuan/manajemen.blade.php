@php
    $LIST_CATEGORY = ['karyawan', 'wirausaha'];
    function getStatusBadgeClass($status)
    {
        return [
            'approved' => 'bg-green-100 text-green-800 border-green-200',
            'rejected' => 'bg-red-100 text-red-800 border-red-200',
            'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
            'returned' => 'bg-blue-100 text-blue-800 border-blue-200',
        ][strtolower($status)] ?? 'bg-gray-100 text-gray-800 border-gray-200';
    }
@endphp

<x-dashboard title="Verifikasi Pengajuan">
    <div class="bg-white border rounded-2xl shadow-sm p-6">
        <section class="flex flex-col gap-7">
            <div class="border-b pb-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">
                            <span class="text-custom">#</span> Manajemen Pengajuan KPR
                        </h1>
                        <p class="mt-2 text-gray-600">
                            Lihat dan modifikasi pengajuan KPR secara langsung.
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col gap-3">
                <div class="overflow-x-auto rounded border">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b">
                                <th class="px-6 py-4 text-sm font-semibold text-gray-600">ID</th>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-left">Nasabah</th>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-left">Telepon</th>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-left">Email</th>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-left">Type</th>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-left">Status</th>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-600">Edited</th>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-600">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach ($pengajuans as $i => $item)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 text-sm text-center">{{ $item['id'] }}</td>
                                    <td class="px-6 py-4 text-sm font-medium">{{ $item['user']['name'] }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $item['user']['phone'] }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $item['user']['email'] }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $item['type'] }}</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-medium border {{ getStatusBadgeClass($item['status']) }}">
                                            {{ strtoupper($item['status']) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-center">
                                        @if ($item['created_at'] == $item['updated_at'])
                                            <span class="text-gray-400">Tidak</span>
                                        @else
                                            <span class="text-custom">Iya</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-3">
                                            <a href="/dashboard/pengajuan/preview/{{ $item['id'] }}"
                                                class="p-2 hover:bg-blue-50 rounded-full transition-colors group">
                                                <x-lucide-eye class="size-5 text-custom group-hover:text-blue-700" />
                                            </a>
                                            <a href="/dashboard/pengajuan/edit/{{ $item['id'] }}"
                                                class="p-2 hover:bg-blue-50 rounded-full transition-colors group">
                                                <x-lucide-pencil class="size-5 text-gray-400 group-hover:text-custom" />
                                            </a>
                                            <button
                                                onclick="pengajuan_verifikasi_delete_{{ $item['id'] }}.showModal()"
                                                class="p-2 hover:bg-blue-50 rounded-full transition-colors group">
                                                <x-lucide-trash class="size-5 text-gray-400 group-hover:text-custom" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <dialog id="pengajuan_verifikasi_delete_{{ $item['id'] }}" class="modal">
                                    <div class="modal-box">
                                        <h3 class="text-lg font-bold">Pembatalan Pengajuan</h3>
                                        <p class="py-4 text-red-500">Jika Anda membatalkan atau menghapus pengajuan KPR,
                                            semua
                                            proses yang sudah dilakukan akan dihentikan dan data Anda akan dihapus. Anda
                                            perlu mengajukan permohonan baru jika ingin melanjutkan.
                                            Pastikan Anda sudah yakin sebelum mengambil tindakan ini.
                                        </p>
                                        <div class="modal-action w-full">
                                            <button
                                                onclick="pengajuan_verifikasi_delete_confirm_{{ $item['id'] }}.showModal()"
                                                class="btn btn-sm !text-white btn-warning ml-auto">Tetap
                                                Hapus</button>
                                            <form method="dialog">
                                                <button class="btn btn-sm !text-white btn-error">Batalkan</button>
                                            </form>
                                        </div>
                                    </div>
                                </dialog>

                                <dialog id="pengajuan_verifikasi_delete_confirm_{{ $item['id'] }}" class="modal">
                                    <div class="modal-box">
                                        <h3 class="text-lg font-bold">Konfirmasi Pembatalan Pengajuan</h3>
                                        <p class="py-4 text-red-500">Apakah Anda Yakin Untuk Melakuakan Hal Ini?</p>
                                        <div class="modal-action w-full">
                                            <form method="POST" action="{{ route('pengajuan.delete', $item['id']) }}">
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
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</x-dashboard>
