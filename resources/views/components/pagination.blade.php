{{-- Pagination bergaya AutoOto (tombol pil) --}}
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col items-center justify-between gap-3 sm:flex-row">
        <p class="font-body text-body-sm tabular-nums text-muted">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </p>
        <div class="flex flex-wrap items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full text-outline"><span class="material-symbols-outlined text-[18px]">chevron_left</span></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-surface text-ink shadow-card hover:bg-primary-tint" aria-label="Sebelumnya"><span class="material-symbols-outlined text-[18px]">chevron_left</span></a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 text-muted">{{ $element }}</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex h-9 min-w-[36px] items-center justify-center rounded-full bg-ink px-3 font-label text-label-md tabular-nums text-on-ink">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="inline-flex h-9 min-w-[36px] items-center justify-center rounded-full bg-surface px-3 font-label text-label-md tabular-nums text-muted shadow-card hover:text-ink">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-surface text-ink shadow-card hover:bg-primary-tint" aria-label="Berikutnya"><span class="material-symbols-outlined text-[18px]">chevron_right</span></a>
            @else
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full text-outline"><span class="material-symbols-outlined text-[18px]">chevron_right</span></span>
            @endif
        </div>
    </nav>
@endif
