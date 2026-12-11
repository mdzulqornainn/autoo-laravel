{{-- Pembuktian anti SQL Injection (admin, hanya mode local) --}}
<x-app-layout title="Demo Keamanan">
    <section class="mx-auto flex max-w-[1280px] flex-col gap-8 px-page-margin pb-section pt-6">
        <x-page-header pill="Demo · hanya mode local" light="Uji" bold="SQL Injection"
                       desc="Membandingkan kueri yang menggabung input ke string SQL (rentan) dengan prepared statement + parameter binding (aman) yang dipakai di seluruh aplikasi." />

        <form method="GET" class="card flex flex-col gap-4 p-6 md:flex-row md:items-end">
            <label class="flex flex-1 flex-col gap-2">
                <span class="font-label text-label-lg text-ink">Input pencarian plat nomor</span>
                <input type="text" name="plat" value="{{ $input }}" class="input-sm font-mono text-body-md">
            </label>
            <button type="submit" class="btn-primary">Jalankan</button>
            <a href="{{ route('demo-keamanan', ['plat' => 'BE 1234 AB']) }}" class="btn-secondary">Contoh normal</a>
        </form>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- A. Rentan --}}
            <article class="card flex flex-col gap-4 border-t-4 border-status-overdue p-6">
                <div class="flex items-center justify-between">
                    <h2 class="font-title text-title-lg">A. Interpolasi string (RENTAN)</h2>
                    <span class="inline-flex rounded-full bg-status-overdue-bg px-3 py-1 font-label text-label-md tabular-nums text-on-status-overdue-bg">
                        {{ count($hasilRentan) }} / {{ $total }} baris
                    </span>
                </div>
                <pre class="overflow-x-auto whitespace-pre-wrap rounded-md bg-ink p-4 font-mono text-[13px] leading-5 text-on-ink">$sql = "... WHERE plat_nomor = '" . $input . "'";

{{ $sqlRentan }}</pre>
                @if ($errorRentan)
                    <p class="font-body text-body-sm text-on-status-overdue-bg">{{ $errorRentan }}</p>
                @elseif (count($hasilRentan) > 1)
                    <p class="font-body text-body-sm text-on-status-overdue-bg">Input mengubah logika WHERE menjadi selalu benar → seluruh data kendaraan bocor.</p>
                @endif
                <ul class="flex flex-wrap gap-1.5">
                    @foreach (array_slice($hasilRentan, 0, 18) as $k)
                        <li class="rounded-full bg-background px-2.5 py-1 font-label text-label-md">{{ $k->plat_nomor }}</li>
                    @endforeach
                </ul>
            </article>

            {{-- B. Aman --}}
            <article class="card flex flex-col gap-4 border-t-4 border-status-safe p-6">
                <div class="flex items-center justify-between">
                    <h2 class="font-title text-title-lg">B. Prepared statement (AMAN)</h2>
                    <span class="inline-flex rounded-full bg-status-safe-bg px-3 py-1 font-label text-label-md tabular-nums text-on-status-safe-bg">
                        {{ count($hasilAman) }} / {{ $total }} baris
                    </span>
                </div>
                <pre class="overflow-x-auto whitespace-pre-wrap rounded-md bg-ink p-4 font-mono text-[13px] leading-5 text-on-ink">DB::select($sql, [$input]);

{{ $sqlAman }}
binding: [{{ var_export($input, true) }}]

// Query Builder / Eloquent:
{{ $sqlBuilder }}</pre>
                <p class="font-body text-body-sm text-on-status-safe-bg">
                    SQL dan data dikirim terpisah. Tanda kutip dan "--" hanya dianggap teks plat nomor, sehingga
                    {{ count($hasilAman) === 0 ? 'tidak ada baris yang cocok.' : 'hanya baris dengan plat persis sama yang tampil.' }}
                </p>
                <ul class="flex flex-wrap gap-1.5">
                    @foreach ($hasilAman as $k)
                        <li class="rounded-full bg-background px-2.5 py-1 font-label text-label-md">{{ $k->plat_nomor }}</li>
                    @endforeach
                </ul>
            </article>
        </div>
    </section>
</x-app-layout>
