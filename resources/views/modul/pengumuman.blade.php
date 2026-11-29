@extends('layouts.app')
@section('judul', 'Pengumuman')
@section('modul', 'pengumuman')
@section('ikon', 'fa-bullhorn')
@section('isi')
    <div class="announcement-layout">
        <section class="panel announcement-compose-panel">
            <div class="panel-heading"><div><span class="eyebrow">PENGUMUMAN SEKOLAH</span><h2>{{ $ubah ? 'Edit Pengumuman' : 'Buat Pengumuman Baru' }}</h2></div></div>
            <x-form-simpan :url="$ubah ? route('pengumuman.update', $ubah->pengumuman_id) : route('pengumuman.store')" aksi="save_announcement" :ubah="$ubah" kelas="form-grid one-column announcement-form">
                <x-isian label="Judul pengumuman" name="judul" :nilai="$ubah->judul ?? ''" maxlength="150" />
                <label class="field"><span>Isi pengumuman</span><textarea name="isi_pengumuman" rows="7" placeholder="Tuliskan informasi untuk warga sekolah..." required>{{ old('isi_pengumuman', $ubah->isi_pengumuman ?? '') }}</textarea></label>
                <x-pilihan label="Tampilkan untuk" name="audiens">
                    <option value="Semua" @selected(old('audiens', $ubah->audiens ?? 'Semua') === 'Semua')>Semua warga sekolah</option>
                    <option value="Guru" @selected(old('audiens', $ubah->audiens ?? '') === 'Guru')>Guru saja</option>
                </x-pilihan>
                <p class="form-note">Pengumuman hanya untuk guru tidak akan ditampilkan kepada akun siswa.</p>
                <button class="button primary" type="submit">{{ $ubah ? 'Simpan perubahan' : 'Publikasikan pengumuman' }}</button>
                @if($ubah)<a class="button outline cancel-button" href="{{ route('pengumuman.index') }}">Batal edit</a>@endif
            </x-form-simpan>
        </section>
        <section class="panel announcement-history-panel">
            <div class="panel-heading"><div><span class="eyebrow">ARSIP</span><h2>Riwayat Pengumuman</h2></div><span class="count">{{ $daftar->count() }} pengumuman</span></div>
            <div class="announcement-list">
                @forelse($daftar as $p)
                    <article class="announcement announcement-card">
                        <small>{{ $p->tanggal_post->format('d-m-Y H:i') }} · {{ $p->audiens === 'Guru' ? 'Guru saja' : 'Semua warga sekolah' }}</small>
                        <b>{{ $p->judul }}</b>
                        <p>{{ $p->isi_pengumuman }}</p>
                        <div class="action-buttons">
                            <a class="btn-action-edit" data-confirm="Buka pengumuman ini untuk diedit?" href="{{ route('pengumuman.index', ['edit_pengumuman' => $p->pengumuman_id]) }}"><i class="fa-solid fa-pen"></i> Edit</a>
                            <form method="post" action="{{ route('pengumuman.destroy', $p->pengumuman_id) }}" data-confirm="Yakin ingin menghapus pengumuman ini?">
                                @csrf @method('DELETE')
                                <input type="hidden" name="action" value="delete_announcement">
                                <button class="btn-action-delete" type="submit" aria-label="Hapus pengumuman"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">Belum ada pengumuman.</div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
