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

<x-dashboard title="Manajemen Pengajuan">
    <div class="bg-white border rounded-2xl shadow-sm p-6">
        <section class="flex flex-col gap-7">
            <div class="border-b pb-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">
                            <span class="text-custom">#</span> Verifikasi Pengajuan KPR
                        </h1>
                        <p class="mt-2 text-gray-600">
                            Admin dapat memberikan note/pesan untuk setiap pengajuan.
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
                                <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-left">Role</th>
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
                                    <td class="px-6 py-4 text-sm">
                                        <span
                                            class="px-3 py-1 rounded-full bg-gray-100 text-gray-800 text-xs font-medium uppercase">
                                            {{ $item['user']['role'] }}
                                        </span>
                                    </td>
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
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</x-dashboard>
