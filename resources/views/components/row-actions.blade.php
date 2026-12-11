{{--
    Tombol edit & hapus di baris tabel.
    Hapus memakai form POST + @method('DELETE') + @csrf dan konfirmasi.
    <x-row-actions :edit="route('bengkel.edit', $b)" :hapus="route('bengkel.destroy', $b)" :label="$b->nama" />
--}}
@props(['edit' => null, 'hapus' => null, 'label' => 'data ini'])
<div class="flex items-center justify-end gap-2">
    @if ($edit)
        <a href="{{ $edit }}" aria-label="Edit {{ $label }}" class="btn-icon bg-primary-tint text-primary">
            <span class="material-symbols-outlined text-[16px]">edit</span>
        </a>
    @endif
    @if ($hapus)
        <form method="POST" action="{{ $hapus }}" onsubmit="return confirm('Hapus {{ addslashes($label) }}? Tindakan ini tidak bisa dibatalkan.')">
            @csrf
            @method('DELETE')
            <button type="submit" aria-label="Hapus {{ $label }}" class="btn-icon bg-status-overdue-bg text-status-overdue">
                <span class="material-symbols-outlined text-[16px]">delete</span>
            </button>
        </form>
    @endif
</div>
