<?php

return [
    'after_or_equal' => ':Attribute harus berupa tanggal setelah atau sama dengan :date.',
    'between' => [
        'numeric' => ':Attribute harus di antara :min dan :max.',
        'string' => ':Attribute harus terdiri dari :min sampai :max karakter.',
    ],
    'boolean' => ':Attribute harus bernilai benar atau salah.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'date' => ':Attribute bukan tanggal yang valid.',
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'exists' => ':Attribute yang dipilih tidak valid.',
    'image' => ':Attribute harus berupa gambar.',
    'in' => ':Attribute yang dipilih tidak valid.',
    'integer' => ':Attribute harus berupa bilangan bulat.',
    'max' => [
        'numeric' => ':Attribute tidak boleh lebih dari :max.',
        'file' => 'Ukuran :attribute tidak boleh lebih dari :max KB.',
        'string' => ':Attribute tidak boleh lebih dari :max karakter.',
    ],
    'mimes' => ':Attribute harus berupa berkas bertipe: :values.',
    'min' => [
        'numeric' => ':Attribute minimal :min.',
        'file' => 'Ukuran :attribute minimal :min KB.',
        'string' => ':Attribute minimal :min karakter.',
    ],
    'required' => ':Attribute wajib diisi.',
    'required_if' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'unique' => ':Attribute sudah digunakan.',
    'uploaded' => ':Attribute gagal diunggah.',
    'custom' => [],
    'attributes' => [
        'name' => 'nama', 'email' => 'email', 'password' => 'password', 'phone' => 'no. HP', 'address' => 'alamat',
        'store_name' => 'nama toko', 'role' => 'peran', 'title' => 'judul', 'body' => 'isi', 'image' => 'foto',
        'price' => 'harga', 'stock' => 'stok', 'category_id' => 'kategori', 'description' => 'deskripsi',
        'shipping_name' => 'nama penerima', 'shipping_phone' => 'no. HP penerima', 'shipping_address' => 'alamat pengiriman',
        'payment_method' => 'metode pembayaran', 'quantity' => 'jumlah', 'rating' => 'rating', 'comment' => 'komentar',
        'from' => 'tanggal awal', 'to' => 'tanggal akhir', 'status' => 'status', 'type' => 'jenis',
    ],
];
