@php
// [label, nama route, pola route aktif]. Tautan hanya tampil bila fiturnya sudah terpasang.
$links = [];
foreach ([
    ['Tiket', 'tickets.create', ['tickets.*', 'payment.*']],
    ['Informasi', 'info', ['info']],
    ['Peta', 'map', ['map']],
    ['Keluhan', 'complaints.create', ['complaints.*']],
] as [$label, $name, $patterns]) {
    if (Route::has($name)) {
        $links[] = [$label, route($name), request()->routeIs(...$patterns)];
    }
}
// "Layanan" menuju kartu layanan di Beranda, yang hanya ada bila minimal satu fitur terpasang.
if ($links) {
    array_unshift($links, ['Layanan', route('home').'#layanan', false]);
}
@endphp
<nav x-data="{ open: false }" class="relative z-20 flex items-center justify-between gap-4 rounded-full bg-white py-2 pr-2 pl-5 shadow-sm md:pl-6">
    <button type="button" @click="open = !open" class="flex items-center gap-2 text-sm font-medium" :aria-expanded="open">
        <x-icon name="menu" class="size-5" /> <span>Menu</span>
    </button>
    <ul class="hidden items-center gap-9 text-sm font-medium md:flex">
        @foreach ($links as [$label, $href, $active])
            <li><a href="{{ $href }}" @class(['relative py-2 transition hover:text-accent', 'text-accent after:absolute after:inset-x-0 after:-bottom-0.5 after:h-0.5 after:rounded-full after:bg-leaf' => $active])>{{ $label }}</a></li>
        @endforeach
    </ul>
    <div class="flex items-center gap-4">
        @if (Route::has('info'))
            <a href="{{ route('info') }}" class="hidden items-center gap-2 text-sm font-medium sm:flex"><x-icon name="search" class="size-4.5" /> Cari</a>
        @endif
        {{-- Akun pengunjung (fitur 5): tombol Masuk, atau inisial nama bila sudah masuk. --}}
        @if (Route::has('akun.masuk'))
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="hidden items-center gap-2 text-sm font-medium sm:flex"><x-icon name="grid" class="size-4.5" /> Dashboard</a>
                @else
                    <div x-data="{ akun: false }" class="relative">
                        <button type="button" @click="akun = !akun" :aria-expanded="akun" aria-label="Menu akun"
                                class="grid size-11 place-items-center rounded-full bg-mint font-serif text-lg text-accent transition hover:bg-soft">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</button>
                        <div x-cloak x-show="akun" x-transition.origin.top.right @click.outside="akun = false"
                             class="absolute top-full right-0 mt-3 w-60 rounded-3xl bg-white p-3 shadow-xl shadow-ink/10">
                            <p class="truncate px-4 pt-2 text-sm font-semibold">{{ auth()->user()->name }}</p>
                            <p class="truncate px-4 pb-2 text-xs text-muted">{{ auth()->user()->email }}</p>
                            <a href="{{ route('akun.saya') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium hover:bg-soft"><x-icon name="user" class="size-4" /> Akun Saya</a>
                            <form method="POST" action="{{ route('akun.keluar') }}">
                                @csrf
                                <button class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-rose-ink hover:bg-rose-bg"><x-icon name="logout" class="size-4" /> Keluar</button>
                            </form>
                        </div>
                    </div>
                @endif
            @else
                <a href="{{ route('akun.masuk') }}" class="flex items-center gap-2 text-sm font-medium transition hover:text-accent"><x-icon name="user" class="size-4.5" /> Masuk</a>
            @endauth
        @endif
        @if (Route::has('tickets.create'))
            <a href="{{ route('tickets.create') }}" class="btn-dark py-3 text-sm">Pesan Tiket</a>
        @else
            <a href="{{ route('admin.login') }}" class="btn-dark py-3 text-sm">Masuk Pengelola</a>
        @endif
    </div>

    <div x-cloak x-show="open" x-transition.origin.top.left @click.outside="open = false"
         class="absolute top-full left-0 mt-3 w-64 rounded-3xl bg-white p-3 shadow-xl shadow-ink/10">
        @foreach ($links as [$label, $href, $active])
            <a href="{{ $href }}" @class(['flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-medium hover:bg-soft', 'bg-soft text-accent' => $active])>{{ $label }} <x-icon name="chevron-right" class="size-4 text-muted" /></a>
        @endforeach
        @if (Route::has('akun.masuk') && ! auth()->check())
            <a href="{{ route('akun.masuk') }}" class="flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-medium hover:bg-soft">Masuk / Daftar <x-icon name="user" class="size-4 text-muted" /></a>
        @endif
        <a href="{{ route('admin.login') }}" class="mt-1 flex items-center justify-between rounded-2xl px-4 py-3 text-xs font-medium text-muted hover:bg-soft">Masuk sebagai pengelola <x-icon name="user" class="size-4" /></a>
    </div>
</nav>
