@props(['cols' => 1, 'pesan' => 'Belum ada data yang cocok.'])
<tr>
    <td colspan="{{ $cols }}" class="px-6 py-12 text-center">
        <div class="flex flex-col items-center gap-2 text-muted">
            <span class="material-symbols-outlined text-[32px]">search_off</span>
            <span class="font-body text-body-md">{{ $pesan }}</span>
        </div>
    </td>
</tr>
