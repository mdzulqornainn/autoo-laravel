{{-- Login — konversi dari desain_stitch/login_autooto (layout split hitam/putih) --}}
<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head', ['title' => 'Masuk'])
</head>
<body class="min-h-screen bg-background font-body text-on-background antialiased">
<main class="grid min-h-screen grid-cols-1 lg:grid-cols-2">
    {{-- Panel kiri (hitam) --}}
    <section class="flex min-h-[540px] flex-col justify-between bg-ink p-8 text-on-ink lg:min-h-screen lg:p-14">
        <div>
            <a href="{{ route('landing') }}" class="font-brand text-brand-wordmark uppercase text-on-ink">AUTOOTO</a>
        </div>
        <div class="my-auto flex flex-col gap-8 py-8">
            <div class="w-full max-w-md">
                <img src="{{ asset('images/login-ilustrasi.png') }}" alt="Ilustrasi mobil tampak samping berwarna indigo"
                     class="h-auto w-full object-contain [mask-image:radial-gradient(ellipse_at_center,black_65%,transparent_98%)]">
            </div>
            <div class="flex flex-col gap-4">
                <x-heading light="Selamat" bold="Datang" size="lg" as="h1" :inverse="true" />
                <p class="max-w-md text-pretty font-body text-body-lg text-outline">
                    Masuk untuk melihat jadwal servis, pengingat, dan riwayat biaya kendaraanmu.
                </p>
            </div>
        </div>
        <p class="font-body text-body-sm text-outline opacity-75">
            &copy; {{ date('Y') }} AutoOto · Servis tepat waktu
        </p>
    </section>

    {{-- Panel kanan (form) --}}
    <section class="flex flex-col items-center justify-center bg-background p-8 lg:p-16">
        <div class="flex w-full max-w-md flex-col gap-8">
            <div>
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-muted transition-colors duration-state-change ease-state-change hover:text-ink">
                    ← Kembali ke Beranda
                </a>
            </div>

            <x-heading light="Masuk ke" bold="AutoOto" />

            @if ($errors->any())
                <div role="alert" class="flex items-center gap-3 rounded-md bg-status-overdue-bg px-4 py-3.5 text-on-status-overdue-bg">
                    <span class="material-symbols-outlined shrink-0 text-[20px] text-status-overdue" aria-hidden="true">error</span>
                    <p class="font-body text-body-sm">{{ $errors->first() }}</p>
                </div>
            @endif

            {{-- @csrf menyisipkan token anti-CSRF; tanpa token, request POST ditolak (419) --}}
            <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
                @csrf
                <div class="flex flex-col gap-2">
                    <label for="email" class="font-label text-label-lg text-ink">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus
                           placeholder="contoh: admin@autooto.test"
                           class="w-full rounded-md border border-outline bg-surface px-4 py-3.5 font-body text-body-md text-on-surface placeholder:text-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                </div>
                <div class="flex flex-col gap-2">
                    <label for="password" class="font-label text-label-lg text-ink">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required placeholder="Masukkan password"
                           class="w-full rounded-md border border-outline bg-surface px-4 py-3.5 font-body text-body-md text-on-surface placeholder:text-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                </div>
                <div class="flex items-center gap-2.5 pt-1">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded-sm border-outline text-primary focus:ring-primary/30">
                    <label for="remember" class="cursor-pointer select-none font-body text-body-md text-muted">Ingat saya</label>
                </div>
                <button type="submit" class="mt-2 inline-flex w-full items-center justify-center rounded-full bg-primary px-8 py-4 text-on-primary shadow-[0_12px_28px_-6px_rgba(91,79,233,0.35)] transition-opacity duration-state-change ease-state-change hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <span class="font-label text-label-lg">Masuk</span>
                </button>
            </form>

            <p class="text-center font-body text-body-sm text-muted">
                Akun demo: admin@autooto.test · budi@autooto.test · sari@autooto.test — password: <span class="font-semibold">password</span>
            </p>
        </div>
    </section>
</main>
</body>
</html>
