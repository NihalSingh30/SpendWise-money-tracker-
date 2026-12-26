<?php

// Hanya aturan yang dipakai di project. Tambahkan di sini saat memakai aturan baru.
return [
    'after_or_equal' => ':Attribute paling awal :date.',
    'before_or_equal' => ':Attribute paling akhir :date.',
    'confirmed' => 'Konfirmasi :attribute tidak sama.',
    'current_password' => 'Kata sandi saat ini salah.',
    'date_format' => ':Attribute tidak valid.',
    'email' => 'Gunakan alamat email yang valid.',
    'exists' => ':Attribute yang dipilih tidak tersedia.',
    'in' => ':Attribute yang dipilih tidak tersedia.',
    'integer' => ':Attribute harus berupa angka bulat.',
    'max' => [
        'numeric' => ':Attribute terlalu besar.',
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'min' => [
        'numeric' => ':Attribute minimal :min.',
        'string' => ':Attribute minimal :min karakter.',
    ],
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'unique' => ':Attribute sudah terdaftar.',

    'custom' => [
        'amount' => ['min' => 'Jumlah harus lebih dari 0.'],
        'category_id' => [
            'exists' => 'Pilih kategori yang sesuai dengan jenis transaksinya.',
            'unique' => 'Kategori ini sudah punya budget bulan ini.',
        ],
        'price' => ['min' => 'Harga harus lebih dari 0.'],
        'transaction_date' => ['before_or_equal' => 'Tanggal tidak boleh di masa depan.'],
    ],

    'attributes' => [
        'amount' => 'jumlah',
        'category_id' => 'kategori',
        'current_password' => 'kata sandi saat ini',
        'description' => 'deskripsi',
        'email' => 'email',
        'item' => 'nama barang',
        'name' => 'nama',
        'password' => 'kata sandi',
        'price' => 'harga',
        'scope' => 'pilihan berlaku',
        'transaction_date' => 'tanggal',
        'type' => 'jenis',
    ],
];
