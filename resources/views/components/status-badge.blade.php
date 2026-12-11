{{--
    Badge status pengingat: Terlambat (merah), Segera (kuning), Aman (hijau).
    <x-status-badge status="Terlambat" />                     → teks "Terlambat"
    <x-status-badge status="Terlambat">lewat 5 hari</x-status-badge> → teks kustom, warna tetap
--}}
@props(['status'])
@php
    $kelas = match ($status) {
        'Terlambat' => 'bg-status-overdue-bg text-on-status-overdue-bg',
        'Segera'    => 'bg-status-soon-bg text-on-status-soon-bg',
        'Aman'      => 'bg-status-safe-bg text-on-status-safe-bg',
        default     => 'bg-background text-muted',
    };
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-3 py-1 font-label text-label-md $kelas"]) }}>
    {{ trim($slot) !== '' ? $slot : $status }}
</span>
