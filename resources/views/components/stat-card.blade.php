{{--
    Kartu statistik dashboard.
    <x-stat-card icon="directions_car" tone="primary" :value="18" label="Total Kendaraan" />
    tone: primary | overdue | soon | safe
--}}
@props(['icon', 'value', 'label', 'tone' => 'primary'])
@php
    $tile = match ($tone) {
        'overdue' => 'bg-status-overdue-bg text-status-overdue',
        'soon'    => 'bg-status-soon-bg text-status-soon',
        'safe'    => 'bg-status-safe-bg text-status-safe',
        default   => 'bg-primary-tint text-primary',
    };
@endphp
<article {{ $attributes->merge(['class' => 'card flex flex-col items-center gap-3 p-6 text-center']) }}>
    <div class="flex h-12 w-12 items-center justify-center rounded-md {{ $tile }}">
        <span class="material-symbols-outlined text-[24px]">{{ $icon }}</span>
    </div>
    <span class="font-headline text-headline-lg tabular-nums text-ink">{{ $value }}</span>
    <span class="font-body text-body-sm text-muted">{{ $label }}</span>
</article>
