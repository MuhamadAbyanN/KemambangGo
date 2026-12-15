<x-layouts.akun title="Masuk" image="danau-senja.jpg"
    tagline="Liburan di Mas Kemambang jadi lebih praktis"
    caption="Masuk untuk melihat riwayat tiket dan memantau keluhanmu kapan saja.">
    <h2 class="mt-6 font-serif text-5xl">Masuk</h2>
    <p class="mt-3 text-sm text-muted">Selamat datang kembali! Masuk dengan akun pengunjungmu.</p>

    @error('email')<p class="mt-5 rounded-2xl bg-rose-bg px-4 py-3 text-sm font-medium text-rose-ink" role="alert">{{ $message }}</p>@enderror

    <form method="POST" action="{{ route('akun.masuk.store') }}" x-data="{ show: false, sending: false }" @submit="sending = true" class="mt-6" novalidate>
        @csrf
        <label for="email" class="label">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
               placeholder="nama@email.com" @class(['input', 'input-error' => $errors->has('email')])>

        <label for="password" class="label mt-5">Kata sandi</label>
        <div class="relative">
            <input id="password" name="password" :type="show ? 'text' : 'password'" required autocomplete="current-password"
                   placeholder="Tulis di sini…" @class(['input pr-24', 'input-error' => $errors->has('password')])>
            <button type="button" @click="show = !show" class="absolute top-1/2 right-4 -translate-y-1/2 text-xs font-semibold text-accent" x-text="show ? 'Sembunyikan' : 'Lihat'"></button>
        </div>
        @error('password')<p class="error">{{ $message }}</p>@enderror

        <label class="mt-5 flex items-center gap-2 text-sm text-muted"><input type="checkbox" name="remember" value="1" class="size-4 accent-leaf"> Ingat saya</label>

        <button class="btn-dark mt-6 w-full" :disabled="sending"><span x-show="!sending">Masuk</span><span x-cloak x-show="sending">Memeriksa…</span></button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">Belum punya akun? <a href="{{ route('akun.daftar') }}" class="link">Daftar sekarang</a></p>
    <div class="mt-6 border-t border-line pt-5 text-center text-xs text-muted">
        Pengelola taman? <a href="{{ route('admin.login') }}" class="font-semibold text-accent hover:text-ink">Masuk Pengelola</a>
    </div>
</x-layouts.akun>
