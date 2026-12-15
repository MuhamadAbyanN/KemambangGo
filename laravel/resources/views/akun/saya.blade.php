<x-layouts.app title="Akun Saya">
    <x-slot:hero><x-hero image="taman-bermain.jpg" title="Halo, {{ e(\Illuminate\Support\Str::of($user->name)->before(' ')) }}!" subtitle="Semua tiket dan keluhanmu di Taman Mas Kemambang ada di sini." /></x-slot:hero>

    <div class="grid gap-6 lg:grid-cols-[360px_1fr]">
        {{-- Profil --}}
        <aside class="card reveal h-fit">
            <div class="flex items-center gap-4">
                <span class="grid size-16 shrink-0 place-items-center rounded-full bg-mint font-serif text-3xl text-accent">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                <div class="min-w-0">
                    <p class="truncate font-serif text-2xl">{{ $user->name }}</p>
                    <p class="truncate text-sm text-muted">{{ $user->email }}</p>
                </div>
            </div>
            <dl class="mt-6 space-y-3 text-sm">
                <div class="row"><dt class="text-muted">Jenis akun</dt><dd><span class="badge-green">Pengunjung</span></dd></div>
                <div class="row"><dt class="text-muted">Bergabung</dt><dd class="font-semibold">{{ $user->created_at?->locale('id')->isoFormat('D MMMM Y') }}</dd></div>
            </dl>
            <form method="POST" action="{{ route('akun.keluar') }}" class="mt-6">
                @csrf
                <button class="btn-outline w-full"><x-icon name="logout" class="size-4" /> Keluar</button>
            </form>
        </aside>

        <div class="space-y-6">
            {{-- Riwayat tiket (hanya bila fitur Penjualan Tiket terpasang) --}}
            @if ($orders !== null)
                <section class="card reveal reveal-2">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="h-card">Tiket Saya</h2>
                        @if (Route::has('tickets.create'))<a href="{{ route('tickets.create') }}" class="btn-dark py-3 text-sm"><x-icon name="ticket" class="size-4" /> Pesan Tiket</a>@endif
                    </div>
                    @forelse ($orders as $order)
                        @php [$label, $tone] = $order->statusLabel(); @endphp
                        <a href="{{ $order->isPaid() ? route('tickets.show', $order) : route('payment.show', $order) }}"
                           class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-soft px-5 py-4 text-sm transition hover:bg-mint">
                            <div>
                                <p class="font-semibold">{{ $order->ticket_code ?? 'Pesanan #'.$order->order_code }}</p>
                                <p class="text-xs text-muted">{{ $order->visit_date->locale('id')->isoFormat('dddd, D MMM Y') }} · {{ $order->quantity() }} orang · {{ \App\Support\Format::rupiah($order->total) }}</p>
                            </div>
                            <span class="badge-{{ $tone }}">{{ $label }}</span>
                        </a>
                    @empty
                        <p class="mt-4 rounded-2xl bg-soft px-5 py-6 text-center text-sm text-muted">Belum ada tiket. Pesanan yang kamu buat saat masuk akan muncul di sini.</p>
                    @endforelse
                </section>
            @endif

            {{-- Riwayat keluhan (hanya bila fitur Keluhan Pelanggan terpasang) --}}
            @if ($complaints !== null)
                <section class="card reveal reveal-3">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="h-card">Keluhan Saya</h2>
                        @if (Route::has('complaints.create'))<a href="{{ route('complaints.create') }}" class="btn-soft py-3 text-sm"><x-icon name="chat" class="size-4" /> Kirim Keluhan</a>@endif
                    </div>
                    @forelse ($complaints as $complaint)
                        <div class="mt-4 rounded-2xl bg-soft px-5 py-4 text-sm">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <p class="font-semibold">{{ $complaint->code() }} · {{ $complaint->category }}</p>
                                <span class="badge-{{ $complaint->statusTone() }}">{{ \App\Models\Complaint::STATUSES[$complaint->status] ?? $complaint->status }}</span>
                            </div>
                            <p class="mt-1 text-xs text-muted">{{ $complaint->location }} · {{ $complaint->created_at->locale('id')->diffForHumans() }}</p>
                            @if ($complaint->reply)
                                <p class="mt-3 rounded-xl bg-white px-4 py-3 text-xs"><span class="font-semibold text-accent">Balasan pengelola:</span> {{ $complaint->reply }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="mt-4 rounded-2xl bg-soft px-5 py-6 text-center text-sm text-muted">Belum ada keluhan.</p>
                    @endforelse
                </section>
            @endif

            @if ($orders === null && $complaints === null)
                <p class="card text-sm text-muted">Riwayat tiket dan keluhan akan tampil di sini setelah fitur tersebut terpasang.</p>
            @endif
        </div>
    </div>
</x-layouts.app>
