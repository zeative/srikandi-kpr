<x-layouts title="Sign Up">
    <section class="min-h-dvh w-full flex flex-col items-center max-w-md mx-auto p-5">
        <img src="/assets/logo-no-bg.png" class="flex-shrink-0" alt="">

        <div class="flex items-center justify-center bg-gray-50 border rounded mb-5 h-16 flex-shrink-0 w-full">
            <h1 class="text-xl font-bold">Masuk ke <span class="text-custom">Dashboard</span></h1>
        </div>

        @if (session('success'))
            <div class="bg-green-500 text-white p-4 rounded mb-4 w-full">
                {{ session('success') }}
            </div>
        @endif

        <form class="flex flex-col gap-3 w-full" action="{{ route('auth.signin') }}" method="POST">
            @csrf

            <label class="form-control w-full">
                <div class="label">
                    <span class="label-text capitalize">Masukan email</span>
                </div>
                <input type="email" name="email" placeholder="contoh@gmail.com" class="input input-bordered w-full"
                    value="{{ old('email') }}" required />
                @error('email')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </label>

            <label class="form-control w-full">
                <div class="label">
                    <span class="label-text capitalize">Masukan password</span>
                </div>
                <input type="password" name="password" placeholder="xxxxxx" class="input input-bordered w-full"
                    required />
                @error('password')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </label>

            <div class="flex flex-col gap-2 w-full text-center">
                <button type="submit" class="btn btn-md mt-5 rounded w-full">Masuk</button>
                <p class="text-sm">Belum punya akun? <a href="/auth/signup" class="text-custom">Daftar</a></p>
            </div>
        </form>
    </section>
</x-layouts>
