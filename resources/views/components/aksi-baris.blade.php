@props(['edit' => null, 'hapus', 'aksi' => 'delete_data', 'pesan' => 'Yakin ingin menghapus data ini?', 'pesanEdit' => 'Buka data ini untuk diedit?'])
<td class="action-cell">
    <div class="action-buttons">
        {{ $slot }}
        @if($edit)<a class="btn-action-edit" data-confirm="{{ $pesanEdit }}" href="{{ $edit }}"><i class="fa-solid fa-pen"></i> Edit</a>@endif
        @if($hapus)
            <form method="post" action="{{ $hapus }}" data-confirm="{{ $pesan }}">
                @csrf @method('DELETE')
                <input type="hidden" name="action" value="{{ $aksi }}">
                <button class="btn-action-delete" type="submit" aria-label="Hapus"><i class="fa-solid fa-trash"></i></button>
            </form>
        @endif
    </div>
</td>
