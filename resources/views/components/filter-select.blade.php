{{--
    Select filter untuk x-search-bar.
    <x-filter-select name="jenis" label="Jenis" :options="['motor' => 'Motor', 'mobil' => 'Mobil']" />
--}}
@props(['name', 'label', 'options' => [], 'kosong' => 'Semua'])
<label class="flex flex-col gap-2">
    <span class="font-label text-label-md uppercase tracking-wider text-muted">{{ $label }}</span>
    <select name="{{ $name }}" class="input-sm">
        <option value="">{{ $kosong }}</option>
        @foreach ($options as $nilai => $teks)
            <option value="{{ $nilai }}" @selected((string) request($name) === (string) $nilai)>{{ $teks }}</option>
        @endforeach
    </select>
</label>
