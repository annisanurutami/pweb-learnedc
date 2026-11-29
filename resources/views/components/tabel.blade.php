@props(['kepala' => [], 'aksi' => false, 'jumlah' => 0, 'kosong' => 'Belum ada data untuk ditampilkan.'])
@if(! $jumlah)
    <div class="empty-state">{{ $kosong }}</div>
@else
    <div class="table-wrap">
        <table @class(['has-actions' => $aksi])>
            <thead><tr>@foreach($kepala as $k)<th>{{ $k }}</th>@endforeach @if($aksi)<th>Aksi</th>@endif</tr></thead>
            <tbody>{{ $slot }}</tbody>
        </table>
    </div>
@endif
