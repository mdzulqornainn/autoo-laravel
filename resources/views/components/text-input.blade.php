{{-- Input teks bergaya design system --}}
@props(['disabled' => false])
<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full rounded-md border border-outline bg-surface px-4 py-3 font-body text-body-md text-on-surface placeholder:text-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 disabled:bg-background']) }}>
