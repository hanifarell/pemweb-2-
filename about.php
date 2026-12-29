<?php
// Judul dan penanda menu aktif untuk header.php
$judulHalaman = 'About Us';
$halamanAktif = 'about';

// Memanggil header dan data anggota (murni array PHP, TANPA database)
require_once 'includes/header.php';
require_once 'data/anggota.php';

// 1. PISAHKAN STRUKTUR PENGURUS DARI DAFTAR ANGGOTA
$daftarPengurus = [];
foreach ($daftarAnggota as $anggota) {
    if ($anggota['is_pengurus'] === true) {
        $daftarPengurus[] = $anggota;
    }
}


// 2. LOGIKA PENCARIAN NAMA MENGGUNAKAN $_GET
$kataKunci = (isset($_GET['cari']) && is_string($_GET['cari'])) ? trim($_GET['cari']) : '';

// Siapkan array hasil filter
$anggotaTampil = [];
foreach ($daftarAnggota as $anggota) {
    // Jika kotak pencarian kosong, tampilkan semua anggota
    // stripos() mencari teks tanpa membedakan huruf besar/kecil
    if ($kataKunci === '' || stripos($anggota['nama'], $kataKunci) !== false) {
        $anggotaTampil[] = $anggota;
    }
}

// Fungsi sederhana untuk membuat 2 huruf inisial nama (contoh: "Budi Santoso" -> "BS")
function buatInisial($namaLengkap)
{
    // Hapus teks tambahan seperti "(Contoh)" supaya inisial tetap rapi
    $namaBersih = trim(preg_replace('/\s*\(.*?\)\s*/', '', $namaLengkap));
    $potongan = explode(' ', $namaBersih);
    $inisial = '';

    foreach ($potongan as $kata) {
        if ($kata !== '') {
            $inisial .= strtoupper(substr($kata, 0, 1));
        }
        if (strlen($inisial) >= 2) {
            break;
        }
    }

    return $inisial !== '' ? $inisial : 'K1';
}
?>

<!-- Judul Halaman -->
<section class="mb-8">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold mb-3">
            Profil Kelas &middot; Angkatan <?php echo htmlspecialchars($profilKelas['angkatan'], ENT_QUOTES, 'UTF-8'); ?>
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
            Tentang <?php echo htmlspecialchars($profilKelas['nama_kelas'], ENT_QUOTES, 'UTF-8'); ?>
        </h1>
        <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed max-w-3xl">
            <?php echo htmlspecialchars($profilKelas['deskripsi'], ENT_QUOTES, 'UTF-8'); ?>
        </p>

        <!-- Ringkasan Info Kelas -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-6 pt-6 border-t border-slate-100">
            <div class="rounded-xl bg-slate-50 p-4 border border-slate-100">
                <p class="text-xs text-slate-500">Program Studi</p>
                <p class="text-sm font-bold text-slate-900 mt-1">
                    <?php echo htmlspecialchars($profilKelas['prodi'], ENT_QUOTES, 'UTF-8'); ?>
                </p>
            </div>
            <div class="rounded-xl bg-slate-50 p-4 border border-slate-100">
                <p class="text-xs text-slate-500">Semester Aktif</p>
                <p class="text-sm font-bold text-slate-900 mt-1">
                    <?php echo htmlspecialchars($profilKelas['semester'], ENT_QUOTES, 'UTF-8'); ?>
                </p>
            </div>
            <div class="rounded-xl bg-slate-50 p-4 border border-slate-100">
                <p class="text-xs text-slate-500">Dosen Wali</p>
                <p class="text-sm font-bold text-slate-900 mt-1">
                    <?php echo htmlspecialchars($profilKelas['dosen_wali'], ENT_QUOTES, 'UTF-8'); ?>
                </p>
            </div>
            <div class="rounded-xl bg-slate-50 p-4 border border-slate-100">
                <p class="text-xs text-slate-500">Total Mahasiswa</p>
                <p class="text-sm font-bold text-slate-900 mt-1">
                    <?php echo count($daftarAnggota); ?> Mahasiswa <span class="text-xs font-normal text-amber-600"></span>
                </p>
            </div>
        </div>

        <!-- Motto Kelas -->
        <div class="mt-5 rounded-xl bg-emerald-50 border border-emerald-100 px-4 py-3 text-sm text-emerald-800">
            <span>Motto Kelas:</span> &ldquo;<?php echo htmlspecialchars($profilKelas['motto'], ENT_QUOTES, 'UTF-8'); ?>&rdquo;
        </div>
    </div>
</section>

<!-- Bagian Struktur Pengurus -->
<section class="mb-10">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2 mb-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Struktur Pengurus Kelas</h2>
        </div>
       
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <?php foreach ($daftarPengurus as $pengurus): ?>
            <article class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm text-center hover:border-emerald-300 transition">
                <div class="w-16 h-16 mx-auto rounded-full bg-emerald-600 text-white font-extrabold text-xl flex items-center justify-center shadow-sm">
                    <?php echo htmlspecialchars(buatInisial($pengurus['nama']), ENT_QUOTES, 'UTF-8'); ?>
                </div>
                <span class="inline-block mt-4 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">
                    <?php echo htmlspecialchars($pengurus['jabatan'], ENT_QUOTES, 'UTF-8'); ?>
                </span>
                <h3 class="mt-2.5 text-base font-bold text-slate-900">
                    <?php echo htmlspecialchars($pengurus['nama'], ENT_QUOTES, 'UTF-8'); ?>
                </h3>
                <p class="text-xs text-slate-500 mt-1">
                    NIM: <?php echo htmlspecialchars($pengurus['nim'], ENT_QUOTES, 'UTF-8'); ?>
                </p>
                <p class="text-xs text-slate-500 mt-0.5">
                    Asal: <?php echo htmlspecialchars($pengurus['asal'], ENT_QUOTES, 'UTF-8'); ?>
                </p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- Bagian Daftar Anggota & Form Pencarian $_GET -->
<section id="daftar-anggota">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Daftar Anggota Kelas</h2>
                <p class="text-sm text-slate-500 mt-0.5">
                    Menampilkan <strong><?php echo count($anggotaTampil); ?></strong> dari <strong><?php echo count($daftarAnggota); ?></strong> anggota
                    <?php if ($kataKunci !== ''): ?>
                        untuk pencarian &ldquo;<strong><?php echo htmlspecialchars($kataKunci, ENT_QUOTES, 'UTF-8'); ?></strong>&rdquo;
                    <?php endif; ?>
                </p>
            </div>

           
        </div>

        <?php if (empty($anggotaTampil)): ?>
            <!-- Pesan jika tidak ada nama yang cocok -->
            <div class="rounded-xl bg-slate-50 border border-dashed border-slate-300 p-8 text-center">
                <p class="text-base font-bold text-slate-800">Anggota tidak ditemukan</p>
                <p class="text-sm text-slate-500 mt-1">
                    Tidak ada nama yang cocok dengan kata kunci &ldquo;<strong><?php echo htmlspecialchars($kataKunci, ENT_QUOTES, 'UTF-8'); ?></strong>&rdquo;.
                </p>
                <a
                    href="about.php#daftar-anggota"
                    class="inline-block mt-4 px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition"
                >
                    Tampilkan Semua Anggota
                </a>
            </div>
        <?php else: ?>
            <!-- Grid kartu anggota yang responsif di HP, tablet, dan laptop -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($anggotaTampil as $anggota): ?>
                    <?php
                    $kelasAvatar = $anggota['is_pengurus']
                        ? 'bg-emerald-600 text-white'
                        : 'bg-slate-100 text-slate-700';
                    $kelasJabatan = $anggota['is_pengurus']
                        ? 'text-emerald-700'
                        : 'bg-slate-100 text-slate-600';
                    ?>
                    <article class="flex items-start gap-3.5 rounded-xl border border-slate-200 p-4 hover:border-emerald-300 hover:bg-slate-50/60 transition">
                        <div class="w-11 h-11 rounded-full shrink-0 font-bold text-sm flex items-center justify-center <?php echo $kelasAvatar; ?>">
                            <?php echo htmlspecialchars(buatInisial($anggota['nama']), ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-slate-900 text-sm leading-snug break-words">
                                <?php echo htmlspecialchars($anggota['nama'], ENT_QUOTES, 'UTF-8'); ?>
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                NIM: <?php echo htmlspecialchars($anggota['nim'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>
                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <span class="px-2 py-0.5 rounded-md text-xs font-semibold <?php echo $kelasJabatan; ?>">
                                    <?php echo htmlspecialchars($anggota['jabatan'], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                                <span class="text-xs text-slate-500">
                                    <?php echo htmlspecialchars($anggota['asal'], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 mt-1.5">
                                Minat: <?php echo htmlspecialchars($anggota['minat'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>