{{--
    Navbar setelah login. Menu berbeda untuk admin dan sopir.
    $jumlahTerlambat disuntikkan oleh View Composer (AppServiceProvider)
    dari view v_status_pengingat.
--}}
@php
    $user = auth()->user();
    $menuMaster = [
        ['kendaraan.index', 'kendaraan.*', 'directions_car', 'Kendaraan'],
        ['bengkel.index', 'bengkel.*', 'home_repair_service', 'Bengkel'],
        ['jenis-servis.index', 'jenis-servis.*', 'build', 'Jenis Servis'],
        ['suku-cadang.index', 'suku-cadang.*', 'inventory_2', 'Suku Cadang'],
        ['sopir.index', 'sopir.*', 'badge', 'Akun Sopir'],
    ];
@endphp

<header x-data="{ buka: false }" class="sticky top-0 z-30 border-b border-outline bg-surface">
    <div class="mx-auto flex h-20 max-w-[1280px] items-center justify-between gap-6 px-page-margin">
        {{-- Kiri: wordmark + logo --}}
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-ink">
            <span class="font-brand text-brand-wordmark uppercase">AUTOOTO</span>
            <x-brand-logo class="hidden sm:block" />
        </a>

        {{-- Tengah: menu utama (desktop) --}}
        <nav class="hidden items-center gap-7 lg:flex" aria-label="Navigasi utama">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-nav-link>
            <x-nav-link :href="route('servis.index')" :active="request()->routeIs('servis.*')">Servis</x-nav-link>

            @if ($user->isAdmin())
                {{-- Dropdown Kelola Data (Alpine.js) --}}
                <div x-data="{ open: false }" class="relative" @click.outside="open = false">
                    <button type="button" @click="open = !open"
                        class="inline-flex items-center gap-1 border-b-2 pb-1 font-label text-label-lg transition-colors duration-state-change
                        {{ request()->routeIs('kendaraan.*', 'bengkel.*', 'jenis-servis.*', 'suku-cadang.*', 'sopir.*') ? 'border-primary text-ink' : 'border-transparent text-muted hover:text-ink' }}">
                        Kelola Data
                        <span class="material-symbols-outlined text-[18px]">expand_more</span>
                    </button>
                    <div x-show="open" x-transition.origin.top x-cloak
                         class="absolute left-1/2 top-10 w-56 -translate-x-1/2 rounded-lg bg-surface p-2 shadow-card">
                        @foreach ($menuMaster as [$rute, $pola, $ikon, $label])
                            <a href="{{ route($rute) }}"
                               class="flex items-center gap-3 rounded-md px-3 py-2 font-label text-label-lg {{ request()->routeIs($pola) ? 'bg-primary-tint text-on-primary-tint' : 'text-ink hover:bg-background' }}">
                                <span class="material-symbols-outlined text-[20px]">{{ $ikon }}</span>{{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <x-nav-link :href="route('pengingat.index')" :active="request()->routeIs('pengingat.*')">
                Pengingat
                @if (($jumlahTerlambat ?? 0) > 0)
                    <span class="inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-status-overdue px-1.5 font-label text-label-md tabular-nums text-on-primary">{{ $jumlahTerlambat }}</span>
                @endif
            </x-nav-link>

            @if ($user->isAdmin())
                <x-nav-link :href="route('laporan.index')" :active="request()->routeIs('laporan.*')">Laporan</x-nav-link>
                <x-nav-link :href="route('audit.index')" :active="request()->routeIs('audit.*')">Audit Log</x-nav-link>
            @endif
        </nav>

        {{-- Kanan: menu akun --}}
        <div class="flex items-center gap-3">
            <div x-data="{ open: false }" class="relative hidden lg:block" @click.outside="open = false">
                <button type="button" @click="open = !open" class="inline-flex items-center gap-2 rounded-full bg-background py-1.5 pl-1.5 pr-3 hover:bg-outline/50">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-ink font-label text-label-md uppercase text-on-ink">{{ mb_substr($user->name, 0, 1) }}</span>
                    <span class="flex flex-col text-left leading-tight">
                        <span class="font-label text-label-md text-ink">{{ \Illuminate\Support\Str::limit($user->name, 16) }}</span>
                        <span class="font-body text-[11px] capitalize text-muted">{{ $user->role }}</span>
                    </span>
                </button>
                <div x-show="open" x-transition.origin.top.right x-cloak class="absolute right-0 top-12 w-48 rounded-lg bg-surface p-2 shadow-card">
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-label text-label-lg text-ink hover:bg-background">
                        <span class="material-symbols-outlined text-[20px]">person</span>Profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-3 rounded-md px-3 py-2 font-label text-label-lg text-status-overdue hover:bg-status-overdue-bg">
                            <span class="material-symbols-outlined text-[20px]">logout</span>Keluar
                        </button>
                    </form>
                </div>
            </div>

            {{-- Tombol menu mobile --}}
            <button type="button" @click="buka = !buka" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-background lg:hidden" aria-label="Buka menu">
                <span class="material-symbols-outlined" x-text="buka ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </div>

    {{-- Menu mobile --}}
    <nav x-show="buka" x-cloak class="border-t border-outline bg-surface px-page-margin py-4 lg:hidden">
        <div class="flex flex-col gap-1 font-label text-label-lg">
            <a href="{{ route('dashboard') }}" class="rounded-md px-3 py-2 hover:bg-background">Dashboard</a>
            <a href="{{ route('servis.index') }}" class="rounded-md px-3 py-2 hover:bg-background">Servis</a>
            <a href="{{ route('pengingat.index') }}" class="rounded-md px-3 py-2 hover:bg-background">Pengingat ({{ $jumlahTerlambat ?? 0 }} terlambat)</a>
            @if ($user->isAdmin())
                @foreach ($menuMaster as [$rute, $pola, $ikon, $label])
                    <a href="{{ route($rute) }}" class="rounded-md px-3 py-2 hover:bg-background">{{ $label }}</a>
                @endforeach
                <a href="{{ route('laporan.index') }}" class="rounded-md px-3 py-2 hover:bg-background">Laporan</a>
                <a href="{{ route('audit.index') }}" class="rounded-md px-3 py-2 hover:bg-background">Audit Log</a>
            @endif
            <a href="{{ route('profile.edit') }}" class="rounded-md px-3 py-2 hover:bg-background">Profil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full rounded-md px-3 py-2 text-left text-status-overdue hover:bg-status-overdue-bg">Keluar</button>
            </form>
        </div>
    </nav>
</header>
