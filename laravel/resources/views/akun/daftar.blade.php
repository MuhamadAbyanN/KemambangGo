<x-layouts.akun title="Daftar Akun" image="gerbang.jpg"
    tagline="Satu akun untuk semua layanan taman"
    caption="Daftar gratis. Pesanan tiket dan keluhan yang kamu buat saat masuk tersimpan otomatis di Akun Saya.">
    <h2 class="mt-6 font-serif text-5xl">Daftar Akun</h2>
    <p class="mt-3 text-sm text-muted">Isi data di bawah ini. Hanya butuh satu menit.</p>

    <form method="POST" action="{{ route('akun.daftar.store') }}"
          x-data="{ show: false, sending: false, pw: '' }" @submit="sending = true" class="mt-6" novalidate>
        @csrf
        <label for="name" class="label">Nama lengkap</label>
        <input id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Tulis di sini…"
               @class(['input', 'input-error' => $errors->has('name')])>
        @error('name')<p class="error">{{ $message }}</p>@enderror

        <label for="email" class="label mt-5">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com"
               @class(['input', 'input-error' => $errors->has('email')])>
        @error('email')<p class="error">{{ $message }}</p>@enderror

        <label for="password" class="label mt-5">Kata sandi</label>
        <div class="relative">
            <input id="password" name="password" x-model="pw" :type="show ? 'text' : 'password'" required autocomplete="new-password"
                   placeholder="Minimal 8 karakter" @class(['input pr-24', 'input-error' => $errors->has('password')])>
            <button type="button" @click="show = !show" class="absolute top-1/2 right-4 -translate-y-1/2 text-xs font-semibold text-accent" x-text="show ? 'Sembunyikan' : 'Lihat'"></button>
        </div>
        {{-- Petunjuk langsung berubah hijau saat syarat terpenuhi. --}}
        <ul class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs">
            <li :class="pw.length >= 8 ? 'text-accent' : 'text-muted'"><span x-text="pw.length >= 8 ? '✓' : '•'"></span> 8 karakter</li>
            <li :class="/[a-zA-Z]/.test(pw) ? 'text-accent' : 'text-muted'"><span x-text="/[a-zA-Z]/.test(pw) ? '✓' : '•'"></span> huruf</li>
            <li :class="/[0-9]/.test(pw) ? 'text-accent' : 'text-muted'"><span x-text="/[0-9]/.test(pw) ? '✓' : '•'"></span> angka</li>
        </ul>
        @error('password')<p class="error">{{ $message }}</p>@enderror

        <label for="password_confirmation" class="label mt-5">Ulangi kata sandi</label>
        <input id="password_confirmation" name="password_confirmation" :type="show ? 'text' : 'password'" required autocomplete="new-password"
               placeholder="Tulis ulang kata sandi" class="input">

        <label class="mt-5 flex items-start gap-2 text-sm text-muted">
            <input type="checkbox" name="setuju" value="1" @checked(old('setuju')) class="mt-0.5 size-4 accent-leaf">
            <span>Saya setuju data ini dipakai untuk layanan KemambangGo.</span>
        </label>
        @error('setuju')<p class="error">{{ $message }}</p>@enderror

        <button class="btn-dark mt-6 w-full" :disabled="sending"><span x-show="!sending">Buat Akun</span><span x-cloak x-show="sending">Membuat akun…</span></button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">Sudah punya akun? <a href="{{ route('akun.masuk') }}" class="link">Masuk</a></p>
</x-layouts.akun>
