<?php

return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
        'numeric' => ':attribute maksimal :max.',
        'file' => ':attribute maksimal :max kilobyte.',
        'array' => ':attribute maksimal :max item.',
    ],
    'min' => [
        'string' => ':attribute minimal :min karakter.',
        'numeric' => ':attribute minimal :min.',
        'array' => ':attribute minimal :min item.',
    ],
    'between' => ['numeric' => ':attribute harus di antara :min dan :max.'],
    'size' => ['array' => ':attribute harus berisi tepat :size item.'],
    'email' => 'Format :attribute tidak valid.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'unique' => ':attribute sudah digunakan.',
    'in' => ':attribute yang dipilih tidak valid.',
    'integer' => ':attribute harus berupa angka bulat.',
    'numeric' => ':attribute harus berupa angka.',
    'date_format' => 'Format :attribute tidak sesuai (:format).',
    'after' => ':attribute harus setelah :date.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berformat: :values.',
    'array' => ':attribute tidak valid.',
    'regex' => 'Format :attribute tidak valid.',

    'attributes' => [
        'nip' => 'NIP', 'nisn' => 'NISN', 'nama_guru' => 'Nama guru', 'nama_siswa' => 'Nama siswa',
        'nama_kelas' => 'Nama kelas', 'nama_mapel' => 'Nama mata pelajaran', 'username' => 'Username',
        'password' => 'Password', 'email' => 'Email', 'no_hp' => 'Nomor HP', 'tanggal' => 'Tanggal',
        'status' => 'Status', 'hari' => 'Hari', 'jam_mulai' => 'Jam mulai', 'jam_selesai' => 'Jam selesai',
        'judul' => 'Judul', 'isi_pengumuman' => 'Isi pengumuman', 'poin' => 'Poin BK',
        'nama_prestasi' => 'Nama prestasi', 'nama_tingkat' => 'Tingkat kelas', 'nama_jurusan' => 'Nama jurusan',
    ],
];
