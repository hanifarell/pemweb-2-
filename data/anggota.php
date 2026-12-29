<?php
/*
 * FILE DATA ANGGOTA & PROFIL KELAS (TANPA DATABASE)
 * Semua data di bawah disimpan menggunakan array PHP biasa.
 * Seluruh nama, NIM, email, dan info kelas di bawah hanya contoh.
 * Silakan ganti dengan data asli Ruang Suara Angkatan 2026 milikmu!
 * Untuk nomor WhatsApp, sengaja dikosongkan/diberi placeholder
 * agar tidak mengarang nomor telepon asli.
 */

// 1. Profil singkat kelas
$profilKelas = [
    'nama_kelas' => 'Ruang Suara',
    'angkatan'   => '2026',
    'prodi'      => 'SISTEM INFORMASI',
    'kampus'     => 'STT TERPADU NURUL FIKRI',
    'semester'   => 'Semester 1 (Ganjil)',
    'dosen_wali' => 'Pak Faiz',
    'ruang_home' => 'Gedung B1-B3 - Ruang 102-201',
    'motto'      => 'Rise Together, Shine Forever!',
    'deskripsi'  => 'KelasKu 01 adalah ruang berkumpul dan berbagi informasi bagi mahasiswa Kelas SI01 Angkatan 2026. Website ini dibuat untuk memudahkan koordinasi jadwal kuliah, tugas, pengumuman penting, dan penyampaian aspirasi bersama.',
];

// 2. Daftar lengkap anggota & pengurus kelas
// Keterangan key:
// - 'nim'         : Nomor Induk Mahasiswa 
// - 'nama'        : Nama lengkap mahasiswa
// - 'jabatan'     : Peran di kelas ('Ketua Kelas', 'Wakil Ketua Kelas', 'Anggota', dll.)
// - 'is_pengurus' : true jika masuk struktur pengurus inti, false jika anggota biasa
// - 'asal'        : Kota asal
// - 'minat'       : Minat / bidang favorit 
// - 'whatsapp'    : Placeholder nomor WA 
// - 'email'       : Alamat email
$daftarAnggota = [
    // --- Pengurus Inti ---
    [
        'nim'         => '0110126152',
        'nama'        => 'Kaysan Latif ',
        'jabatan'     => 'Ketua Kelas',
        'is_pengurus' => true,
        'asal'        => 'Bekasi',
        'minat'       => 'Web Development',
        'whatsapp'    => '6288298661352',
        'email'       => '0110126152@student.nurulfikri.ac.id',
    ],
    [
        'nim'         => '0110126070',
        'nama'        => 'Kayla Rajwa Islami',
        'jabatan'     => 'Wakil Ketua Kelas',
        'is_pengurus' => true,
        'asal'        => 'Depok',
        'minat'       => 'UI/UX Design',
        'whatsapp'    => '6283872892071',
        'email'       => '0110126094@student.nurulfikri.ac.id',
    ],
    [
        'nim'         => '0110126038',
        'nama'        => 'Shella Aulia Gumelar',
        'jabatan'     => 'Sekretaris',
        'is_pengurus' => true,
        'asal'        => 'Bogor',
        'minat'       => 'Dokumentasi & Riset Pengembangan',
        'whatsapp'    => '6285777702823',
        'email'       => '0110126038@student.nurulfikri.ac.id',
    ],

    [
        'nim'         => '0110126149',
        'nama'        => 'Ela Latifah',
        'jabatan'     => 'Penanggung Jawab Mata Kuliah',
        'is_pengurus' => false,
        'asal'        => 'Bogor',
        'minat'       => 'Desain Grafis',
        'whatsapp'    => '6281585861195',
        'email'       => '0110126149@student.nurulfikri.ac.id',
    ],
    [
        'nim'         => '0110126035',
        'nama'        => 'Sinta Bela',
        'jabatan'     => 'Penanggung Jawab Mata Kuliah',
        'is_pengurus' => false,
        'asal'        => 'Bogor',
        'minat'       => 'Jaringan Komputer',
        'whatsapp'    => '6285779430461',
        'email'       => '0110126035@student.nurulfikri.ac.id',
    ],
    [
        'nim'         => '0110126075',
        'nama'        => 'Ahmad Faizul Adnan',
        'jabatan'     => 'Penanggung Jawab Mata Kuliah',
        'is_pengurus' => false,
        'asal'        => 'Bogor',
        'minat'       => 'Desain Grafis',
        'whatsapp'    => '6285210561194',
        'email'       => '0110126075@student.nurulfikri.ac.id',
    ],
    [
        'nim'         => '0110126094',
        'nama'        => 'Hanif Rabbani Najam',
        'jabatan'     => 'Penanggung Jawab Mata Kuliah',
        'is_pengurus' => false,
        'asal'        => 'Bogor',
        'minat'       => 'UI/UX Design',
        'whatsapp'    => '6285925580042',
        'email'       => '0110126094@student.nurulfikri.ac.id',
    ]
]
;