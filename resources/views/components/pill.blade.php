{{-- Label pil hitam huruf kapital, mis. "PENGINGAT SERVIS" --}}
<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full bg-ink px-4 py-1.5 uppercase text-on-ink']) }}>
    <span class="font-label text-label-pill">{{ $slot }}</span>
</span>
