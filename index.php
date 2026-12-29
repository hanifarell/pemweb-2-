<?php
// Judul dan penanda menu aktif untuk header.php
$judulHalaman = 'Home';
$halamanAktif = 'home';

// Memanggil bagian header (sekaligus mengatur zona waktu Asia/Jakarta)
require_once 'includes/header.php';

// 1. LOGIKA SAPAAN SESUAI WAKTU (ZONA ASIA/JAKARTA)

$jamSekarang = (int) date('H'); // Mengambil jam format 0 - 23

if ($jamSekarang >= 5 && $jamSekarang < 11) {
    $sapaan = 'Selamat Pagi guys';
    $pesanSingkat = 'Awali hari dengan semangat belajar di kelas!';
} elseif ($jamSekarang >= 11 && $jamSekarang < 15) {
    $sapaan = 'Selamat Siang guys';
    $pesanSingkat = 'Semoga tetap lancar ya Belajarnya! .';
} elseif ($jamSekarang >= 15 && $jamSekarang < 18) {
    $sapaan = 'Selamat Sore guys';
    $pesanSingkat = 'Jangan lupa pembelajaran hari ini ya!.';
} else {
    $sapaan = 'Selamat Malam guys';
    $pesanSingkat = 'Semangat ya mengerjakan tugasnya. jangan lupa istirahat!';
}

// Array nama hari & bulan 
$namaHari = [
    1 => 'Senin',
    2 => 'Selasa',
    3 => 'Rabu',
    4 => 'Kamis',
    5 => 'Jumat',
    6 => 'Sabtu',
    7 => 'Minggu',
];

$namaBulan = [
    1  => 'Januari',
    2  => 'Februari',
    3  => 'Maret',
    4  => 'April',
    5  => 'Mei',
    6  => 'Juni',
    7  => 'Juli',
    8  => 'Agustus',
    9  => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember',
];

$nomorHariIni = (int) date('N'); // 1 (Senin) sampai 7 (Minggu)
$tanggalLengkap = $namaHari[$nomorHariIni] . ', ' . date('j') . ' ' . $namaBulan[(int) date('n')] . ' ' . date('Y');
$waktuWib = date('H:i');


// 2.  JADWAL KULIAH MINGGUAN
$jadwalMingguan = [
    1 => [ // Senin
        ['jam' => '08:00 - 10:00', 'matkul' => 'Pembentukan Karakter',   'ruang' => 'B3-201',  'dosen' => 'Akhmad Arip, S.Kom.'],
        ['jam' => '10:40 - 11:40', 'matkul' => 'Literasi Digital',       'ruang' => 'B3-201',  'dosen' => 'Laisa Nurin Mentari, S.Kom., M.M.S.I.'],
    ],
    2 => [ // Selasa
        ['jam' => '08:00 - 10:40', 'matkul' => 'DDP',    'ruang' => 'B3-102',        'dosen' => 'Reza Maulana, S.Kom., M.Kom.'],
        ['jam' => '13:00 - 15:00', 'matkul' => 'MatKom', 'ruang' => 'B3-102',        'dosen' => 'Akhmam Fahmi, S.Mat., M.Pd.'],
    ],
    3 => [ // Rabu
        ['jam' => '08:00 - 10:40', 'matkul' => 'Sistem Operasi',      'ruang' => 'B1-101',      'dosen' => 'Muh Syaiful Romadhon, S.Kom., M.Kom.'],
        ['jam' => '13:00 - 16:40', 'matkul' => 'Pemrograman Web',     'ruang' => 'B1-101',      'dosen' => 'Nasrul, S.Pdi., S.Kom., M.Kom.'],
    ],
    4 => [ // kamis
        ['jam' => '-', 'matkul' => 'Ihiy Libur',       'ruang' => '-',      'dosen' => '-'],
        ['jam' => '-', 'matkul' => 'Ihiy Libur',       'ruang' => '-',      'dosen' => '-'],
    
    ],
     5 => [ // Jumat
        ['jam' => '09:00aktif - 10:40', 'matkul' => 'Pengantar Sistem Informasi',       'ruang' => 'B3-102',      'dosen' => 'Shelly Pramudiawardani, S.T., M.Kom.'],
        ['jam' => '13:30 - 14:40', 'matkul' => 'Bahasa Indonesia',                 'ruang' => 'B3-102',      'dosen' => 'Drs. Sapto Waluyo, M.Sc.'],
    
    ],
];

// Ambil jadwal untuk hari ini 
$jadwalHariIni = isset($jadwalMingguan[$nomorHariIni]) ? $jadwalMingguan[$nomorHariIni] : [];


// 3.  DAFTAR DEADLINE TUGAS
// Catatan: Tanggal contoh di bawah dibuat otomatis dari hari ini
$daftarTugas = [
    [
        'judul'    => 'Bahasa Pemrograman PHP',
        'matkul'   => 'Pemrograman Web Dasar',
        'deadline' => date('Y-m-d', strtotime('+10 days')) . ' 23:59', // [CONTOH] Ganti tanggal asli
        'catatan'  => 'Upload folder proyek ke dalam Github.',
    ],
    [
        'judul'    => 'Latihan LMS modul 10-15',
        'matkul'   => 'Dasar-Dasar Pemrograman',
        'deadline' => date('Y-m-d', strtotime('+1 days')) . ' 17:00', // [CONTOH] Ganti tanggal asli
        'catatan'  => 'Dikumpulkan dalam format PDF (maksimal 20 MB).',
    ],
    [
        'judul'    => 'Memindahkan file dengan Ubuntu',
        'matkul'   => 'Sistem Operasi',
        'deadline' => date('Y-m-d', strtotime('+7 days')) . ' 23:59', // [CONTOH] Ganti tanggal asli
        'catatan'  => 'Praktek Mandiri dengan ubuntu',
    ],
]; 
?>

<!-- Bagian Banner  -->
<section class=" overflow-hidden  bg-gradient-to-br from-emerald-600 via-teal-600 to-cyan-600 text-white p-6 sm:p-10">


    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div class="max-w-2xl">
           

            <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                <?php echo htmlspecialchars($sapaan, ENT_QUOTES, 'UTF-8'); ?>, SISONE!
            </h1>
            

            <!-- Tombol shortcut -->
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="pengumuman.php" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-white text-emerald-800 font-bold text-sm hover:bg-emerald-50 transition shadow-sm">
                    Lihat Pengumuman
                </a>
                <a href="aspirasi.php" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-emerald-500 text-white border border-white/30 font-bold text-sm hover:bg-emerald-500/60 transition">
                    Kirim Aspirasi
                </a>
            </div>
        </div>

        <!-- Kartu ringkas jumlah jadwal & tugas -->
        <div class="grid grid-cols-2 gap-3 lg:w-64 shrink-0">
            <div class="bg-white/20 backdrop-blur-sm rounded p-4 border border-white/20">
                <p class="text-xs text-emerald-100 font-medium">Jadwal today</p>
                <p class="text-3xl font-extrabold mt-1"><?php echo count($jadwalHariIni); ?></p>
                <p class="text-xs text-emerald-100 mt-0.5">Mata kuliah</p>
            </div>
            <div class="bg-white/15 backdrop-blur-sm rounded p-4 border border-white/20">
                <p class="text-xs text-emerald-100 font-medium">Tugas Uhuy</p>
                <p class="text-3xl font-extrabold mt-1"><?php echo count($daftarTugas); ?></p>
                <p class="text-xs text-emerald-100 mt-0.5">Perlu dikerjakan</p>
            </div>
        </div>
    </div>
</section>

<!-- Grid Utama: Jadwal Hari Ini & Hitung Mundur Tenggat Tugas -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mt-8">

    <!-- Kolom Kiri: Jadwal Hari Ini -->
    <section class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Jadwal Today</h2>
                <p class="text-sm text-slate-500 mt-0.5">
                    Hari <?php echo htmlspecialchars($namaHari[$nomorHariIni], ENT_QUOTES, 'UTF-8'); ?> -
                    <span class="text-red-800 font-semibold">Contoh aja Mas</span>
                </p>
            </div>
            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">
                <?php echo htmlspecialchars($namaHari[$nomorHariIni], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        </div>

        <?php if (empty($jadwalHariIni)): ?>
            <!-- Tampilan jika hari Sabtu atau Minggu -->
            <div class="rounded-xl bg-slate-50 border border-dashed border-slate-300 p-6 text-center">
                <p class="text-base font-semibold text-slate-800">Tidak ada jadwal kuliah hari ini</p>
                <p class="text-sm text-slate-500 mt-1">
                   Gunakan waktu ini untuk beristirahat atau mencicil tugas!
                </p>
                
            </div>
        <?php else: ?>
            <!-- Daftar jadwal kuliah hari ini -->
            <div class="space-y-3">
                <?php foreach ($jadwalHariIni as $sesi): ?>
                    <article class="rounded-xl border border-slate-200 bg-slate-50/60 p-4 hover:border-emerald-300 hover:bg-emerald-50/30 transition">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <h3 class="font-bold text-slate-900">
                                <?php echo htmlspecialchars($sesi['matkul'], ENT_QUOTES, 'UTF-8'); ?>
                            </h3>
                            <span class="inline-flex w-fit items-center px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-700 text-xs font-semibold">
                                <?php echo htmlspecialchars($sesi['jam'], ENT_QUOTES, 'UTF-8'); ?> WIB
                            </span>
                        </div>
                        <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs sm:text-sm text-slate-600">
                            <span>Ruang: <strong class="font-medium text-slate-800"><?php echo htmlspecialchars($sesi['ruang'], ENT_QUOTES, 'UTF-8'); ?></strong></span>
                            <span>Dosen: <strong class="font-medium text-slate-800"><?php echo htmlspecialchars($sesi['dosen'], ENT_QUOTES, 'UTF-8'); ?></strong></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Kolom Kanan: Hitung Mundur Tenggat Tugas -->
    <section class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <div class="flex items-start justify-between gap-4 mb-5">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Daftar Deadline Tugas</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Diperhatikan ya Guys tanngal dan waktunya! &middot;
                <span class="text-amber-600 font-medium">Contoh aja ini mah der</span>
            </p>
        </div>
        
    </div>

    <div class="space-y-4">
        <?php foreach ($daftarTugas as $tugas): ?>
            <?php
            // Daftar Tenggat Deadline
            $timestampDeadline = strtotime($tugas['deadline']);
            if ($timestampDeadline !== false) {
                $deadlineTampil = date('j', $timestampDeadline) . ' ' . $namaBulan[(int) date('n', $timestampDeadline)] . ' ' . date('Y, H:i', $timestampDeadline) . ' WIB';
            } else {
                $deadlineTampil = 'Format tanggal belum valid';
            }
            ?>
            <article class="rounded-xl border border-slate-200 p-4 hover:border-slate-300 transition">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                    <div>
                        <p class="text-xs font-semibold text-emerald-600">
                            <?php echo htmlspecialchars($tugas['matkul'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                        <h3 class="font-bold text-slate-900 mt-0.5">
                            <?php echo htmlspecialchars($tugas['judul'], ENT_QUOTES, 'UTF-8'); ?>
                        </h3>
                    </div>
                </div>
                <p class="text-xs text-slate-500 mt-2">
                    Batas: <span class="font-medium text-slate-700"><?php echo htmlspecialchars($deadlineTampil, ENT_QUOTES, 'UTF-8'); ?></span>
                </p>
                <p class="text-xs sm:text-sm text-slate-600 mt-1.5">
                    <?php echo htmlspecialchars($tugas['catatan'], ENT_QUOTES, 'UTF-8'); ?>
                </p>
            </article>
        <?php endforeach; ?>
    </div>
    </section>
</div>


<?php
// Memanggil bagian footer untuk menutup halaman
require_once 'includes/footer.php';
?>
