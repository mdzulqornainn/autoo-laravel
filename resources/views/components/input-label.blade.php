{{-- Label form --}}
@props(['value'])
<label {{ $attributes->merge(['class' => 'mb-2 block font-label text-label-lg text-ink']) }}>
    {{ $value ?? $slot }}
</label>
