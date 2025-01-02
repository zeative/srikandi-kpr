<x-layouts title="Sign Up">
    <section class="min-h-dvh w-full flex flex-col items-center max-w-md mx-auto p-5">
        <img src="/assets/logo-no-bg.png" class="flex-shrink-0" alt="">

        <div class="flex items-center justify-center bg-gray-50 border rounded mb-5 h-16 flex-shrink-0 w-full">
            <h1 class="text-xl font-bold">Daftar <span class="text-custom">Akun</span></h1>
        </div>

        <form class="flex flex-col gap-3 w-full" action="{{ route('auth.signup') }}" method="POST">
            @csrf

            <label class="form-control w-full">
                <div class="label">
                    <span class="label-text capitalize">Masukan nama</span>
                </div>
                <input type="text" name="name" placeholder="nama" class="input input-bordered w-full"
                    value="{{ old('name') }}" required />
                @error('name')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </label>

            <label class="form-control w-full">
                <div class="label">
                    <span class="label-text capitalize">Masukan no. telepon</span>
                </div>
                <input type="number" name="phone" placeholder="628xxxx" class="input input-bordered w-full"
                    value="{{ old('phone') }}" required />
                @error('phone')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </label>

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

            <label class="form-control w-full">
                <div class="label">
                    <span class="label-text capitalize">Konfirmasi password</span>
                </div>
                <input type="password" name="password_confirmation" placeholder="xxxxxx"
                    class="input input-bordered w-full" required />
                @error('password')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </label>

            <div class="flex flex-col gap-2 w-full text-center">
                <button type="submit" class="btn btn-md mt-5 rounded w-full">Daftar</button>
                <p class="text-sm">Sudah punya akun? <a href="/auth/signin" class="text-custom">Login</a></p>
            </div>
        </form>
    </section>
</x-layouts>
