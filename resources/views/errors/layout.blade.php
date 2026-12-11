{{--
    Template halaman error — konversi dari desain_stitch/404_autooto.
    Dipakai oleh 403, 404, 419, 500, 4xx, 5xx dengan @extends.
    Pesan teknis TIDAK pernah ditampilkan ke pengguna (hanya pesan ramah).
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head', ['title' => trim($__env->yieldContent('kode')) . ' · ' . trim($__env->yieldContent('judul'))])
</head>
<body class="flex min-h-screen flex-col bg-background font-body text-on-background antialiased">
<header class="border-b border-outline bg-surface">
    <div class="mx-auto flex h-20 max-w-[1280px] items-center justify-between px-page-margin">
        <a href="{{ route('landing') }}" class="font-brand text-brand-wordmark uppercase text-ink">AUTOOTO</a>
        <a href="{{ route('landing') }}" aria-label="AutoOto Beranda" class="inline-flex items-center justify-center text-ink"><x-brand-logo /></a>
        <a href="{{ route('dashboard') }}" class="font-label text-label-lg text-muted transition-colors duration-state-change ease-state-change hover:text-ink">Dashboard</a>
    </div>
</header>

<main class="flex flex-1 items-center justify-center px-page-margin py-16">
    <div class="flex w-full max-w-lg flex-col items-center gap-6 text-center">
        <div class="w-full max-w-sm">
            <img src="{{ asset('images/ilustrasi-404.png') }}" alt="Ilustrasi mobil mogok dengan uap"
                 class="h-auto w-full object-contain mix-blend-multiply brightness-[1.03] [mask-image:radial-gradient(ellipse_at_center,black_62%,transparent_98%)]">
        </div>

        @php($kode = str_split(trim($__env->yieldContent('kode'))))
        <div class="flex select-none items-center justify-center gap-1" aria-label="{{ implode('', $kode) }}">
            @foreach ($kode as $i => $digit)
                <span class="font-display tabular-nums {{ $i === 1 ? 'text-display-lg-bold-mobile md:text-display-lg-bold text-primary' : 'text-display-lg-light-mobile md:text-display-lg-light text-ink' }}">{{ $digit }}</span>
            @endforeach
        </div>

        <h1 class="text-balance font-headline text-headline-lg text-ink">@yield('judul')</h1>
        <p class="text-pretty font-body text-body-lg text-muted">@yield('pesan')</p>

        <div class="flex flex-wrap justify-center gap-3 pt-2">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-full bg-primary px-8 py-4 text-on-primary shadow-[0_12px_28px_-6px_rgba(91,79,233,0.35)] transition-opacity duration-state-change ease-state-change hover:opacity-90">
                <span class="font-label text-label-lg">Kembali ke Dashboard</span>
            </a>
            <a href="javascript:history.back()" class="inline-flex items-center justify-center rounded-full border-[1.5px] border-ink px-8 py-4 text-ink hover:bg-ink hover:text-on-ink">
                <span class="font-label text-label-lg">Halaman Sebelumnya</span>
            </a>
        </div>
    </div>
</main>

<x-footer />
</body>
</html>
