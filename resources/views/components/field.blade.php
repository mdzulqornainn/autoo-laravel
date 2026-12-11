{{--
    Satu field form lengkap: label + input + pesan error.
    <x-field name="merk" label="Merk" :value="$k->merk" required />
    type="select" → isi <option> lewat slot.
    Field yang error diberi gaya merah (sesuai desain "Biaya tidak boleh negatif").
--}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'help' => null])
@php
    $error = $errors->first($name);
    $kelas = $error
        ? 'w-full rounded-md border-2 border-status-overdue bg-status-overdue-bg px-4 py-3 font-body text-body-md text-on-status-overdue-bg focus:outline-none focus:ring-2 focus:ring-status-overdue/20'
        : 'w-full rounded-md border border-outline bg-background px-4 py-3 font-body text-body-md text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
@endphp
<div class="flex flex-col gap-2">
    <label for="{{ $name }}" class="font-label text-label-lg text-ink">
        {{ $label }}@if ($attributes->has('required'))<span class="text-status-overdue">*</span>@endif
    </label>

    @if ($type === 'select')
        <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->merge(['class' => $kelas]) }} @if ($error) aria-invalid="true" @endif>
            {{ $slot }}
        </select>
    @elseif ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="3" {{ $attributes->merge(['class' => $kelas]) }}>{{ old($name, $value) }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}"
               {{ $attributes->merge(['class' => $kelas . ' tabular-nums']) }} @if ($error) aria-invalid="true" @endif>
    @endif

    @if ($error)
        <span class="font-body text-body-sm text-on-status-overdue-bg">{{ $error }}</span>
    @elseif ($help)
        <span class="font-body text-body-sm text-muted">{{ $help }}</span>
    @endif
</div>
