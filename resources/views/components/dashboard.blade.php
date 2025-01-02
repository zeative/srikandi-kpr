<x-layouts :title="$title">

    @php
        $SIDEBAR_ITEMS = [
            ['title' => 'Dashboard', 'href' => 'dashboard', 'icon' => 'gauge'],
            ['title' => 'Minta Pengajuan', 'href' => 'dashboard/pengajuan', 'icon' => 'file-input'],
            ['title' => 'Manajemen Pengajuan', 'href' => 'dashboard/pengajuan/manajemen', 'icon' => 'layers'],
            ['title' => 'Verifikasi Pengajuan', 'href' => 'dashboard/pengajuan/verifikasi', 'icon' => 'check-circle'],
            ['title' => 'Ketersediaan Rumah', 'href' => 'dashboard/pengajuan/ketersediaan', 'icon' => 'home'],
        ];

        if (Auth::user()->role == 'admin') {
            $SIDEBAR_ITEMS = array_filter($SIDEBAR_ITEMS, function ($item) {
                return in_array($item['title'], ['Dashboard', 'Verifikasi Pengajuan', 'Ketersediaan Rumah']);
            });
        } elseif (Auth::user()->role == 'nasabah') {
            $SIDEBAR_ITEMS = array_filter($SIDEBAR_ITEMS, function ($item) {
                return in_array($item['title'], ['Minta Pengajuan', 'Manajemen Pengajuan', 'Ketersediaan Rumah']);
            });
        } else {
            $SIDEBAR_ITEMS = array_filter($SIDEBAR_ITEMS, function ($item) {
                return in_array($item['title'], []);
            });
        }
    @endphp


    <div class="drawer lg:drawer-open">
        <input id="my-drawer-2" type="checkbox" class="drawer-toggle" />
        <div class="drawer-content h-full flex flex-col">
            <div class="navbar sticky top-0 bg-white w-full {{ isset($hideNavbar) ? 'hidden' : '' }}">
                <div class="mx-2 flex-1 px-2 capitalize">{{ str_replace('/', ' ▸ ', $path) }}</div>

                <div class="hidden flex-none lg:block">
                    <ul class="menu menu-horizontal">
                        <form action="{{ route('auth.signout') }}" method="POST">
                            @csrf
                            <li>
                                <button type="submit"
                                    class="btn btn-sm text-white rounded-md bg-custom">Logout</button>
                            </li>
                        </form>
                    </ul>
                </div>
                <div class="flex-none lg:hidden">
                    <label for="my-drawer-2" aria-label="open sidebar" class="btn btn-square btn-ghost">
                        <svg class="inline-block h-6 w-6 stroke-custom">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </label>
                </div>
            </div>
            <main
                class="flex-1 z-10 p-10 border-t border-gray-300 rounded-t-[40px] h-[calc(100%-4rem)] bg-gray-50 overflow-y-auto {{ isset($class) ? $class : '' }}">
                @if (session('success'))
                    <div class="bg-green-500/50 py-2 px-4 border text-base mb-5 rounded">
                        <h1>
                            {{ session('success') }}
                        </h1>
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-500/50 py-2 px-4 border text-base mb-5 rounded">
                        <h1>
                            {{ session('error') }}
                        </h1>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
        <div class="drawer-side border-r border-gray-300 z-[99999] h-[calc(100%)]">
            <label for="my-drawer-2" aria-label="close sidebar" class="drawer-overlay"></label>
            <ul class="menu bg-white text-base-content h-full w-80 py-4 p-0 gap-3 {{ isset($hideSidebar) ? 'hidden' : '' }}">
                <li class="px-4 pb-2 mb-3 border-gray-300 border-b">
                    <a class="flex items-center gap-4 text-lg font-bold">
                        <img src="/assets/meta/icons.png" class="flex-shrink-0 w-10" alt="">
                        <h1>
                            <span class="text-custom">KPR</span>
                            Dashboard
                        </h1>
                    </a>
                </li>

                @foreach ($SIDEBAR_ITEMS as $item)
                    <li class="px-4 mb-1">
                        <a href="{{ '/' . $item['href'] }}"
                            class="{{ $item['href'] == $path ? 'active font-bold' : '' }} flex items-center gap-3">
                            <x-dynamic-component :component="'lucide-' . $item['icon']"
                                class="{{ $item['href'] == $path ? 'stroke-[2.5] !stroke-custom' : '' }} size-5 stroke-custom/60" />
                            {!! $item['title'] !!}
                        </a>
                    </li>
                @endforeach
                <li class="mt-auto w-full md:hidden">
                    <form action="{{ route('auth.signout') }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit" class="btn btn-sm text-white w-full rounded-md bg-custom">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</x-layouts>
