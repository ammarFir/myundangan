<?php

//daftar semua tema undangan yang tersedia
//key (misal "klasik") adalah nilai yang disimpan di kolom undangans.tema
//tema baru cukup ditambah satu entri di sini, lalu dropdown dan controller otomatis ikut

return [

    //tema yang dipakai kalau undagan belum punya pilihan tema (kolom tema kosong) atau isinya tidak dikenal
    'default' => 'klasik',

    'daftar' => [

    'klasik' => [
        'nama' => 'Klasik' ,
        'deskripsi' => 'Tema gelap sederhana dengan cover layar penuh',
        'view' => 'undangan.show',//view yg dirender
        'thumbnail' => 'images/temas/klasik.png',
        'demo' => 'demo-klasik'
    ],

    'floral' => [
        'nama' => 'Floral' ,
        'deskripsi' => 'Tema terang dengan hiasan bunga dan cover tirai yang membuka',
        'view' => 'temas.floral.show',
        'thumbnail' => 'images/temas/floral.png',
        'demo' => 'demo-floral'
    ],

        'islamic-emerald' => [
        'nama' => 'Islamic Emerald',
        'deskripsi' => 'Tema Islami gelap dengan lengkung mihrab dan ornamen geometri emas.',
        'view' => 'temas.islamic-emerald.show',
        'thumbnail' => 'images/temas/islamic-emerald.png', // diisi nanti di langkah thumbnail
        'demo' => 'demo-islamic-emerald',
    ],



    'taman-bergerak' => [
        'nama' => 'Taman Bergerak',
        'deskripsi' => 'Tema taman terang dengan bunga, kupu-kupu, awan, lebah, dan elemen bergerak di setiap section.',
        'view' => 'temas.taman-bergerak.show',
        'thumbnail' => '',
        'demo' => 'demo-taman-bergerak',
    ]

    
],
];