<?php

 //FILE DATA PENGUMUMAN KELAS (TANPA DATABASE)
// Daftar kategori yang dipakai untuk filter di halaman pengumuman.php
$kategoriPengumuman = [
    'Akademik',
    'Tugas',
    'Acara',
    'Umum',
];

// Daftar pengumuman 

$daftarPengumuman = [
    [
        'id'        => 1,
        'judul'     => 'Perubahan Ruang Kuliah Pemrograman Web Dasar',
        'kategori'  => 'Akademik',
        'tanggal'   => '2026-12-21', // [DATA CONTOH]
        'penulis'   => 'Sekretaris Kelas ',
        'penting'   => true,
        'ringkasan' => 'Pertemuan Pemrograman Web minggu ini dipindah sementara ke Lab Komputer 2 karena perawatan perangkat.',
        'isi'       => 'Halo teman-teman Kelas 01! Diinformasikan bahwa kuliah Pemrograman Web Dasar hari Senin minggu ini dipindahkan dari Lab Komputer 1 ke Lab Komputer 2 (Gedung B Lantai 2). Mohon hadir 10 menit lebih awal dan membawa flashdisk atau tautan repositori masing-masing.',
    ],
    [
        'id'        => 2,
        'judul'     => 'Pengingat Tenggat Mini Website KelasKu 01',
        'kategori'  => 'Tugas',
        'tanggal'   => '2026-12-20', // [DATA CONTOH]
        'penulis'   => 'Ketua Kelas ',
        'penting'   => true,
        'ringkasan' => 'Pastikan semua halaman PHP sudah berjalan di XAMPP lokal sebelum batas pengumpulan.',
        'isi'       => 'Jangan lupa untuk menyelesaikan tugas Pemrograman Web Dasar berupa website KelasKu 01 (PHP native tanpa database dan memakai Tailwind CSS CDN). Cek kembali agar semua input pengguna memakai htmlspecialchars() dan tidak ada error saat dibuka di browser HP maupun laptop.',
    ],
    [
        'id'        => 3,
        'judul'     => 'Kumpul Santai & Diskusi Kelompok Angkatan 2026',
        'kategori'  => 'Acara',
        'tanggal'   => '2026-12-18', // [DATA CONTOH]
        'penulis'   => 'Wakil Ketua Kelas ',
        'penting'   => false,
        'ringkasan' => 'Akan diadakan kumpul santai bersama di area taman kampus usai kuliah hari Jumat.',
        'isi'       => 'Untuk mempererat kekompakan Kelas 01 Angkatan 2026 sekaligus berbagi tips menghadapi minggu UAS, pengurus mengajak teman-teman berkumpul santai hari Jumat pukul 10.30 WIB di Gazebo Taman Kampus. Tidak wajib, tetapi sangat diharapkan bisa hadir!',
    ],
    [
        'id'        => 4,
        'judul'     => 'Pengumpulan Uang Kas Bulan Desember',
        'kategori'  => 'Umum',
        'tanggal'   => '2026-12-16', // [DATA CONTOH]
        'penulis'   => 'Bendahara Kelas ',
        'penting'   => false,
        'ringkasan' => 'Pengingat iuran kas kelas bulanan untuk keperluan cetak materi dan kegiatan bersama.',
        'isi'       => 'Bagi teman-teman yang belum menyetorkan kas bulan Desember, silakan koordinasi langsung dengan Bendahara Kelas di ruang kelas atau lewat halaman Contact Us. Laporan kas bulanan akan dibagikan setiap akhir bulan di grup kelas.',
    ],
    [
        'id'        => 5,
        'judul'     => 'Jadwal Simulasi Ujian Akhir Semester (UAS)',
        'kategori'  => 'Akademik',
        'tanggal'   => '2026-12-14', // [DATA CONTOH]
        'penulis'   => 'Sekretaris Kelas ',
        'penting'   => true,
        'ringkasan' => 'Prodi akan mengadakan simulasi ujian berbasis komputer minggu depan sebagai persiapan UAS.',
        'isi'       => 'Mahasiswa diwajibkan mengikuti simulasi ujian agar terbiasa dengan sistem pengerjaan soal. Silakan siapkan akun portal kampus masing-masing dan laporkan ke pengurus jika mengalami kendala login sebelum jadwal simulasi dimulai.',
    ],
    [
        'id'        => 6,
        'judul'     => 'Latihan Tambahan Algoritma & Pemrograman',
        'kategori'  => 'Tugas',
        'tanggal'   => '2026-12-11', // [DATA CONTOH]
        'penulis'   => 'Ketua Kelas ',
        'penting'   => false,
        'ringkasan' => 'Modul 4 mengenai flowchart dan pseudocode sudah dibagikan, kumpulkan dalam format PDF.',
        'isi'       => 'Dosen menginformasikan bahwa latihan Modul 4 bersifat individu. Pastikan penamaan file mengikuti format NIM_Nama_Modul4.pdf agar memudahkan proses penilaian. Jika ada soal yang membingungkan, silakan tanyakan di sesi belajar bareng.',
    ],
    [
        'id'        => 7,
        'judul'     => 'Piket Kebersihan Ruang Kelas Semester 1',
        'kategori'  => 'Umum',
        'tanggal'   => '2026-12-08', // [DATA CONTOH]
        'penulis'   => 'Wakil Ketua Kelas ',
        'penting'   => false,
        'ringkasan' => 'Ayo jaga kerapian ruang kelas bersama: matikan AC dan proyektor setelah jam kuliah terakhir.',
        'isi'       => 'Mohon kerja sama seluruh anggota Kelas 01 untuk selalu memastikan sampah dibuang pada tempatnya, papan tulis dihapus setelah digunakan, serta lampu dan proyektor dimatikan saat meninggalkan ruangan.',
    ],
];
