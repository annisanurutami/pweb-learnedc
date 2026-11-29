@props(['url', 'aksi', 'ubah' => false, 'berkas' => false, 'kelas' => 'form-grid'])
<form method="post" action="{{ $url }}" class="{{ $kelas }}" @if($berkas) enctype="multipart/form-data" @endif>
    @csrf
    @if($ubah) @method('PUT') @endif
    <input type="hidden" name="action" value="{{ $aksi }}">
    {{ $slot }}
</form>
