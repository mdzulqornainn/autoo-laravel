<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head', ['title' => $title ?? null])
</head>
<body class="flex min-h-screen flex-col bg-background font-body text-on-background antialiased">
    {{-- Navbar publik (landing) — grid 3 kolom sesuai desain --}}
    <header class="sticky top-0 z-30 border-b border-outline bg-surface">
        <div class="mx-auto grid h-20 max-w-[1280px] grid-cols-2 items-center px-page-margin md:grid-cols-3">
            <div class="flex items-center">
                <a href="{{ route('landing') }}" class="font-brand text-brand-wordmark uppercase text-ink">AUTOOTO</a>
            </div>
            <div class="hidden items-center justify-center md:flex">
                <a href="{{ route('landing') }}" aria-label="AutoOto Beranda" class="inline-flex items-center justify-center text-ink">
                    <x-brand-logo />
                </a>
            </div>
            <nav class="flex items-center justify-end gap-6 lg:gap-8" aria-label="Navigasi utama">
                <x-nav-link class="hidden sm:inline-flex" href="{{ route('landing') }}#fitur" :active="request()->routeIs('landing')">Fitur</x-nav-link>
                <x-nav-link class="hidden sm:inline-flex" href="{{ route('landing') }}#cara-kerja">Cara Kerja</x-nav-link>
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-full bg-ink px-6 py-2.5 text-on-ink transition-opacity duration-state-change ease-state-change hover:opacity-85">
                        <span class="font-label text-label-lg">Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full bg-ink px-6 py-2.5 text-on-ink transition-opacity duration-state-change ease-state-change hover:opacity-85">
                        <span class="font-label text-label-lg">Masuk</span>
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
