{{--
    Pesan flash (toast) dari session: success | error | warning.
    Controller cukup: return back()->with('success', 'Data tersimpan.');
    Error validasi Form Request ditampilkan sebagai ringkasan merah.
    Pesan di-escape oleh {{ }} sehingga aman dari XSS.
--}}
@php
    $pesan = [
        'success' => ['check_circle', 'text-status-safe', 'bg-surface text-ink'],
        'warning' => ['warning', 'text-status-soon', 'bg-status-soon-bg text-on-status-soon-bg'],
        'error'   => ['error', 'text-status-overdue', 'bg-status-overdue-bg text-on-status-overdue-bg'],
    ];
@endphp

<div class="flex flex-col items-end gap-3">
    @foreach ($pesan as $kunci => [$ikon, $warnaIkon, $kelas])
        @if (session($kunci))
            <div x-data="{ tampil: true }" x-show="tampil" x-transition.opacity.duration.240ms role="status"
                 class="{{ $kelas }} inline-flex max-w-xl items-center gap-3 rounded-lg px-4 py-3 shadow-[0_12px_32px_-8px_rgba(31,31,31,0.10)]">
                <span class="material-symbols-outlined shrink-0 text-[20px] {{ $warnaIkon }}"
                      style="font-variation-settings: 'FILL' 1, 'wght' 400;" aria-hidden="true">{{ $ikon }}</span>
                <span class="font-body text-body-sm">{{ session($kunci) }}</span>
                <button type="button" @click="tampil = false" class="ml-2 text-muted hover:text-ink" aria-label="Tutup">
                    <span class="material-symbols-outlined text-[16px]">close</span>
                </button>
            </div>
        @endif
    @endforeach

    @if ($errors->any())
        <div role="alert" class="w-full rounded-md bg-status-overdue-bg px-4 py-3.5 text-on-status-overdue-bg">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined shrink-0 text-[20px] text-status-overdue" aria-hidden="true">error</span>
                <p class="font-label text-label-lg">Periksa kembali isian berikut:</p>
            </div>
            <ul class="ml-9 mt-1 list-disc font-body text-body-sm">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
