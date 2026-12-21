<x-layouts.app title="Informasi Taman">
    <x-slot:hero><x-hero image="tulisan-mas-kemambang.jpg" title="Informasi Taman" subtitle="Jam buka, harga tiket, fasilitas, aturan kunjungan, dan pengumuman terbaru." /></x-slot:hero>
    @php
        $S = \App\Models\Setting::class;
        $facilityPhotos = [
            ['img' => 'musala.jpg', 'name' => 'Musala', 'category' => 'Musala'],
            ['img' => 'mushola2.jpg', 'name' => 'Pondok Musala', 'category' => 'Musala'],

            ['img' => 'pendopo-joglo.jpg', 'name' => 'Gazebo & Pendopo', 'category' => 'Gazebo'],
            ['img' => 'gazebo-lampu.jpg', 'name' => 'Gazebo Lampu', 'category' => 'Gazebo'],
            ['img' => 'gazebokecil.jpg', 'name' => 'Gazebo Kecil', 'category' => 'Gazebo'],
            ['img' => 'danau-gazebo.jpg', 'name' => 'Gazebo Danau', 'category' => 'Gazebo'],

            ['img' => 'danau-senja.jpg', 'name' => 'Danau Senja', 'category' => 'Spot Foto Taman Apung'],
            ['img' => 'danau-perahu.jpg', 'name' => 'Danau Perahu', 'category' => 'Spot Foto Taman Apung'],
            ['img' => 'jembatan-pelangi.jpg', 'name' => 'Jembatan Pelangi', 'category' => 'Spot Foto Taman Apung'],
            ['img' => 'tulisan-mas-kemambang.jpg', 'name' => 'Landmark Mas Kemambang', 'category' => 'Spot Foto Taman Apung'],
            ['img' => 'jalan-lampu.jpg', 'name' => 'Jalan Lampu', 'category' => 'Spot Foto Taman Apung'],
            ['img' => 'jalan-merah.jpg', 'name' => 'Jalan Merah', 'category' => 'Spot Foto Taman Apung'],
            ['img' => 'plaza.jpg', 'name' => 'Plaza', 'category' => 'Spot Foto Taman Apung'],
            ['img' => 'gerbang.jpg', 'name' => 'Gerbang Utama', 'category' => 'Spot Foto Taman Apung'],

            ['img' => 'taman-bermain.jpg', 'name' => 'Taman Bermain', 'category' => 'Arena Bermain'],
            ['img' => 'perahu-bebek.jpg', 'name' => 'Perahu Bebek', 'category' => 'Arena Bermain'],

            ['img' => 'warung-bang-karman.jpg', 'name' => 'Warung Bang Karman', 'category' => 'Kuliner'],
            ['img' => 'warung-mbah-pri.jpg', 'name' => 'Warung Mbah Pri', 'category' => 'Kuliner'],

            ['img' => 'kantor.jpg', 'name' => 'Kantor & Pusat Informasi', 'category' => 'Pusat Informasi'],
            ['img' => 'toilet.jpg', 'name' => 'Toilet Umum', 'category' => 'Toilet Umum'],
            ['img' => 'livemusic.jpg', 'name' => 'Live Music', 'category' => 'Hiburan'],
        ];
        $categories = array_values(array_unique(array_column($facilityPhotos, 'category')));
    @endphp

    <div class="grid gap-6 md:grid-cols-3">
        @foreach ([
            ['clock', 'Jam Buka', $S::get('jam_buka').' – '.$S::get('jam_tutup'), 'Setiap hari', true],
            ['ticket', 'Harga Tiket', \App\Support\Format::rupiah($S::price()).' / orang', 'Dewasa dan anak sama', true],
            ['pin', 'Lokasi', $S::get('alamat'), 'Kabupaten Banyumas, Jawa Tengah 53115', false],
        ] as $i => [$icon, $label, $value, $note, $serif])
            <div class="reveal reveal-{{ $i + 1 }} rounded-[28px] bg-white p-7">
                <span class="icon-badge"><x-icon name="{{ $icon }}" /></span>
                <p class="mt-4 text-xs text-muted">{{ $label }}</p>
                <p class="mt-1 {{ $serif ? 'font-serif text-2xl' : 'text-sm font-bold' }}">{{ $value }}</p>
                <p class="mt-1 text-xs text-muted">{{ $note }}</p>
            </div>
        @endforeach
    </div>

    <section class="card mt-6 md:mt-10" x-data="{
        selected: 'semua',
        offset: 0,
        perView: 4,
        baseImg: @js(asset('images')),
        photos: @js($facilityPhotos),
        selectCategory(cat) {
            this.selected = (cat !== 'semua' && this.selected === cat) ? 'semua' : cat;
            this.offset = 0;
        },
        get filtered() {
            if (this.selected === 'semua') return this.photos;
            return this.photos.filter(p => p.category === this.selected);
        },
        get maxOffset() {
            return Math.max(0, this.filtered.length - this.perView);
        },
        get shown() {
            return this.filtered.slice(this.offset, this.offset + this.perView);
        },
        prev() {
            this.offset = Math.max(0, this.offset - 1);
        },
        next() {
            this.offset = Math.min(this.maxOffset, this.offset + 1);
        }
    }">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Fasilitas</p>
                <h2 class="h-step">Fasilitas Taman</h2>
            </div>

            <div class="flex items-center gap-2" x-cloak x-show="filtered.length > perView">
                <button type="button" @click="prev()" :disabled="offset === 0"
                        class="grid size-10 place-items-center rounded-full bg-soft text-xl leading-none text-ink transition hover:bg-mint disabled:opacity-40"
                        aria-label="Foto sebelumnya">&lsaquo;</button>
                <button type="button" @click="next()" :disabled="offset >= maxOffset"
                        class="grid size-10 place-items-center rounded-full bg-soft text-xl leading-none text-ink transition hover:bg-mint disabled:opacity-40"
                        aria-label="Foto berikutnya">&rsaquo;</button>
            </div>
        </div>

        <div class="mt-5 flex flex-wrap gap-2">
            <button type="button" @click="selectCategory('semua')" class="chip" :class="selected === 'semua' && 'chip-on'">
                Semua
            </button>
            @foreach ($categories as $cat)
                <button type="button" @click="selectCategory(@js($cat))"
                        class="chip" :class="selected === @js($cat) && 'chip-on'">
                    {{ $cat }}
                </button>
            @endforeach
        </div>

        <div class="mt-6 grid grid-cols-2 gap-3 md:grid-cols-4">
            <template x-for="p in shown" :key="p.img">
                <figure class="group relative overflow-hidden rounded-2xl">
                    <img :src="baseImg + '/' + p.img" :alt="p.name" loading="lazy"
                         class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105">
                    <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink/70 to-transparent p-3 text-xs font-semibold text-white"
                                x-text="p.name"></figcaption>
                </figure>
            </template>
        </div>
    </section>

    <div class="mt-6 grid gap-6 md:mt-10 lg:grid-cols-[1.45fr_1fr]">
        <section class="card">
            <p class="eyebrow">Aturan</p>
            <h2 class="h-step">Aturan Kunjungan</h2>
            <ol class="mt-5 space-y-3">
                @foreach (['Jaga kebersihan dan buang sampah pada tempatnya', 'Anak-anak wajib didampingi orang tua', 'Dilarang berenang atau turun ke area kolam', 'Ikuti arahan petugas taman'] as $i => $rule)
                    <li class="row justify-start py-4"><span class="icon-badge size-7 text-xs font-bold">{{ $i + 1 }}</span>{{ $rule }}</li>
                @endforeach
            </ol>
        </section>
        <section class="card-dark h-fit">
            <h2 class="font-serif text-3xl">Pengumuman &amp; Agenda</h2>
            <ul class="mt-5 space-y-3">
                @forelse ($announcements as $a)
                    <li class="flex items-center gap-4 rounded-2xl bg-white/10 p-3">
                        <span class="flex size-14 shrink-0 flex-col items-center justify-center rounded-xl bg-gradient-to-b from-leaf to-accent leading-none">
                            <span class="text-[9px] font-semibold uppercase">{{ $a->starts_at->isToday() ? 'Hari ini' : $a->starts_at->locale('id')->isoFormat('ddd') }}</span>
                            <span class="mt-1 font-serif text-xl">{{ $a->starts_at->day }}</span>
                        </span>
                        <div><p class="text-sm font-semibold">{{ $a->title }}</p><p class="text-xs text-white/70">{{ $a->detail }}</p></div>
                    </li>
                @empty
                    <li class="rounded-2xl bg-white/10 p-4 text-sm text-white/75">Belum ada pengumuman.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <section class="card mt-6 md:mt-10">
        <p class="eyebrow">FAQ</p>
        <h2 class="h-step">Pertanyaan Umum</h2>
        <div class="mt-5 grid gap-4 md:grid-cols-3">
            @foreach ([
                ['Bagaimana cara membeli tiket?', 'Pesan lewat menu Tiket, lalu bayar dengan QRIS, e-wallet, atau virtual account bank.'],
                ['Apakah anak-anak perlu tiket?', 'Ya, tiket anak sama dengan dewasa, '.\App\Support\Format::rupiah($S::price()).' per orang.'],
                ['Ke mana saya melapor jika ada masalah?', 'Gunakan menu Keluhan, lalu pantau statusnya di website.'],
            ] as [$q, $a])
                <details class="group rounded-3xl bg-soft p-5" open>
                    <summary class="cursor-pointer list-none text-sm font-semibold">{{ $q }}</summary>
                    <p class="mt-2 text-xs text-muted">{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </section>
</x-layouts.app>