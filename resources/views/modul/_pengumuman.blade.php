<section class="panel">
    <div class="panel-heading"><div><span class="eyebrow">TERBARU</span><h2>Pengumuman Sekolah</h2></div></div>
    @forelse($pengumuman as $p)
        <div class="announcement"><small>{{ $p->tanggal_post->translatedFormat('d F Y') }}</small><b>{{ $p->judul }}</b><p>{{ $p->isi_pengumuman }}</p></div>
    @empty
        <div class="empty-state">Belum ada pengumuman.</div>
    @endforelse
</section>
