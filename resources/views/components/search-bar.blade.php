{{--
    Toolbar pencarian & filter (form GET → query string, bisa di-bookmark).
    <x-search-bar placeholder="Cari plat / merk..."> ...filter tambahan... </x-search-bar>
    Nilai input di-escape oleh Blade {{ }} (aman XSS).
--}}
@props(['placeholder' => 'Cari...', 'action' => url()->current()])
<form method="GET" action="{{ $action }}"
      class="card grid grid-cols-1 items-end gap-4 p-5 md:grid-cols-[minmax(0,2fr)_repeat(auto-fit,minmax(140px,1fr))_auto]">
    <div class="flex flex-col gap-2">
        <span class="font-label text-label-md uppercase tracking-wider text-muted">Cari</span>
        <div class="relative">
            <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[18px] text-muted" aria-hidden="true">search</span>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder }}" aria-label="Kata kunci pencarian" class="input-sm w-full pl-10">
        </div>
    </div>

    {{ $slot }}

    <div class="flex items-center gap-4">
        <button type="submit" class="rounded-full bg-primary px-5 py-2.5 font-label text-label-md text-on-primary transition-opacity duration-state-change hover:opacity-90">Terapkan</button>
        <a href="{{ $action }}" class="font-label text-label-md text-muted underline underline-offset-4 hover:text-ink">Reset</a>
    </div>
</form>
