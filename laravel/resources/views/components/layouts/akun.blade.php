{{-- FITUR 5: tata letak halaman Masuk dan Daftar pengunjung (foto taman di kiri, form di kanan). --}}
@props(['title', 'image' => 'danau-senja.jpg', 'tagline', 'caption'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · KemambangGo</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <div class="mx-auto grid min-h-screen max-w-[1440px] gap-6 p-3 md:p-6 lg:grid-cols-[1fr_600px]">
        <div class="relative hidden overflow-hidden rounded-[32px] lg:block">
            <img src="{{ asset('images/'.$image) }}" alt="" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-ink/85 via-ink/30 to-ink/10"></div>
            <a href="{{ route('home') }}" class="absolute top-10 left-12 inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-2 text-sm font-medium text-white backdrop-blur transition hover:bg-white/30">
                <x-icon name="arrow-left" class="size-4" /> Kembali ke Beranda
            </a>
            <div class="absolute right-12 bottom-12 left-12 text-white">
                <span class="rounded-full bg-white/20 px-3 py-1 text-xs backdrop-blur">Akun Pengunjung</span>
                <h1 class="reveal mt-5 max-w-xl font-serif text-6xl leading-[1.05]">{{ $tagline }}</h1>
                <p class="reveal reveal-2 mt-5 max-w-md text-sm text-white/90">{{ $caption }}</p>
            </div>
        </div>
        <div class="grid place-items-center py-8 md:py-10">
            <div class="reveal w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-muted hover:text-accent lg:hidden">
                    <x-icon name="arrow-left" class="size-4" /> Beranda
                </a>
                <div class="rounded-[36px] bg-white p-8 md:p-11">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <span class="icon-badge"><x-icon name="pin" /></span><span class="font-serif text-2xl">KemambangGo</span>
                    </a>
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
    <x-toast />
</body>
</html>
