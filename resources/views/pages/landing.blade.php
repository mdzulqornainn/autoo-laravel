{{-- Landing page — konversi dari desain_stitch/landing_page_autooto --}}
<x-guest-layout title="Pengingat Servis Kendaraan">
    {{-- Hero --}}
    <section class="mx-auto max-w-[1280px] px-page-margin py-16 lg:py-24">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
            <div class="flex flex-col items-start gap-7 lg:col-span-6">
                <x-pill>Aplikasi pengingat servis</x-pill>
                <x-heading light="Servis" bold="Tepat Waktu" size="lg" as="h1" />
                <p class="max-w-prose text-pretty font-body text-body-lg text-muted">
                    Jangan sampai oli telat ganti atau servis berkala terlewat. AutoOto mencatat riwayat servis motor dan mobil,
                    lalu mengingatkan kapan harus kembali ke bengkel.
                </p>
                <div class="flex flex-wrap items-center gap-4 pt-1">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full bg-primary px-8 py-4 text-on-primary shadow-[0_12px_28px_-6px_rgba(91,79,233,0.35)] transition-opacity duration-state-change ease-state-change hover:opacity-90">
                        <span class="font-label text-label-lg">Mulai Sekarang</span>
                    </a>
                    <a href="#fitur" class="inline-flex items-center justify-center rounded-full border-[1.5px] border-ink bg-transparent px-8 py-4 text-ink transition-colors duration-state-change ease-state-change hover:bg-ink hover:text-on-ink">
                        <span class="font-label text-label-lg">Lihat Fitur</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-12 items-center gap-4 lg:col-span-6">
                <div class="col-span-5 flex items-center justify-center">
                    <img src="{{ asset('images/hero-landing.png') }}" alt="Ilustrasi mobil tampak atas berwarna lavender"
                         class="h-auto w-full max-w-[240px] object-contain mix-blend-multiply brightness-[1.03] [mask-image:radial-gradient(ellipse_at_center,black_62%,transparent_98%)]">
                </div>
                <div class="col-span-7 flex flex-col gap-5">
                    @foreach ([
                        ['notifications_active', 'bg-status-overdue-bg text-status-overdue', 'Ganti Oli', 'text-on-status-overdue-bg', 'Terlambat 16 hari', ''],
                        ['calendar_month', 'bg-status-soon-bg text-status-soon', 'Tune Up', 'text-on-status-soon-bg', '2 hari lagi', 'translate-x-6'],
                        ['check_circle', 'bg-status-safe-bg text-status-safe', 'Servis Rem', 'text-on-status-safe-bg', 'Aman · 56 hari', 'translate-x-2'],
                    ] as [$ikon, $tile, $judul, $warna, $ket, $geser])
                        <article class="flex items-center gap-4 rounded-lg bg-surface p-4 text-on-surface shadow-[0_16px_40px_-10px_rgba(31,31,31,0.10)] {{ $geser }}">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-md {{ $tile }}">
                                <span class="material-symbols-outlined text-[24px]">{{ $ikon }}</span>
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <h3 class="font-title text-title-md">{{ $judul }}</h3>
                                <p class="font-label text-label-md {{ $warna }}">{{ $ket }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur utama --}}
    <section id="fitur" class="bg-surface py-section">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-12 px-page-margin">
            <x-heading light="Fitur" bold="Utama" />
            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['history_edu', 'Catat Riwayat Servis', 'Simpan nota servis lengkap: jenis pekerjaan, suku cadang, odometer, bengkel, dan biaya dalam satu transaksi.'],
                    ['notifications_active', 'Pengingat Otomatis', 'Jadwal servis berikutnya dihitung dari interval tiap jenis servis dengan status Terlambat, Segera, dan Aman.'],
                    ['manage_search', 'Cari & Filter', 'Temukan data servis berdasarkan plat, merk, bengkel, jenis kendaraan, rentang tanggal, dan status.'],
                    ['payments', 'Laporan Biaya', 'Rekap biaya per bulan, per bengkel, dan per jenis servis, lengkap dengan ekspor CSV.'],
                ] as [$ikon, $judul, $isi])
                    <article class="card flex h-full flex-col gap-4 p-7">
                        <div class="flex h-12 w-12 items-center justify-center rounded-md bg-primary-tint text-primary">
                            <span class="material-symbols-outlined text-[24px]">{{ $ikon }}</span>
                        </div>
                        <h3 class="font-title text-title-lg text-on-surface">{{ $judul }}</h3>
                        <p class="text-pretty font-body text-body-md text-muted">{{ $isi }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cara kerja --}}
    <section id="cara-kerja" class="bg-background py-section">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-12 px-page-margin">
            <x-heading light="Cara" bold="Kerja" />
            <div class="grid grid-cols-1 items-stretch gap-8 md:grid-cols-3">
                @foreach ([
                    ['01', 'Masuk', 'Masuk dengan akun yang dibuatkan admin untuk membuka daftar kendaraan yang kamu pegang.'],
                    ['02', 'Catat Servis', 'Catat jenis servis, suku cadang, tanggal, dan kilometer. Stok dan total biaya dihitung otomatis.'],
                    ['03', 'Pantau Pengingat', 'Cek status pengingat setiap saat agar servis berkala tidak pernah terlewat.'],
                ] as [$no, $judul, $isi])
                    <article class="flex h-full flex-col gap-4 rounded-xl bg-surface p-8 shadow-[0_12px_36px_-8px_rgba(31,31,31,0.06)]">
                        <span class="font-step text-step-number-mobile tabular-nums text-primary lg:text-step-number">{{ $no }}</span>
                        <h3 class="font-title text-title-lg text-on-surface">{{ $judul }}</h3>
                        <p class="text-pretty font-body text-body-md text-muted">{{ $isi }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="mx-auto max-w-[1280px] px-page-margin pb-section">
        <div class="flex flex-col items-start justify-between gap-6 rounded-xl bg-ink px-10 py-12 text-on-ink md:flex-row md:items-center lg:px-14 lg:py-14">
            <h2 class="text-balance font-headline text-headline-lg text-on-ink">Siap merawat kendaraanmu?</h2>
            <a href="{{ route('login') }}" class="inline-flex shrink-0 items-center justify-center rounded-full bg-primary px-8 py-4 text-on-primary transition-opacity duration-state-change ease-state-change hover:opacity-90">
                <span class="font-label text-label-lg">Masuk ke AutoOto</span>
            </a>
        </div>
    </section>
</x-guest-layout>
