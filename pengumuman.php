<?php
// Judul dan penanda menu aktif untuk header.php
$judulHalaman = 'Pengumuman';
$halamanAktif = 'pengumuman';

// Memanggil header dan data pengumuman (murni array PHP, TANPA database)
require_once 'includes/header.php';
require_once 'data/pengumuman.php';

// ------------------------------------------------------------------
// 1. AMBIL & VALIDASI FILTER DARI $_GET
// ------------------------------------------------------------------
// Contoh URL: pengumuman.php?kategori=Tugas&cari=website
// is_string() mencegah TypeError PHP 8 jika URL dimanipulasi menjadi array (?cari[]=abc)
$kategoriDipilih = (isset($_GET['kategori']) && is_string($_GET['kategori'])) ? trim($_GET['kategori']) : '';
$kataKunci       = (isset($_GET['cari']) && is_string($_GET['cari'])) ? trim($_GET['cari']) : '';

// Pastikan kategori dari URL benar-benar ada di daftar kategori yang diizinkan
if ($kategoriDipilih !== '' && !in_array($kategoriDipilih, $kategoriPengumuman, true)) {
    $kategoriDipilih = '';
}

// ------------------------------------------------------------------
// 2. FILTER DATA PENGUMUMAN SESUAI KATEGORI & PENCARIAN
// ------------------------------------------------------------------
$pengumumanTampil = [];
foreach ($daftarPengumuman as $item) {
    // Cek kecocokan kategori
    $cocokKategori = ($kategoriDipilih === '' || $item['kategori'] === $kategoriDipilih);

    // Cek kecocokan kata kunci di judul, ringkasan, atau isi (tidak peka huruf besar/kecil)
    $cocokKataKunci = (
        $kataKunci === '' ||
        stripos($item['judul'], $kataKunci) !== false ||
        stripos($item['ringkasan'], $kataKunci) !== false ||
        stripos($item['isi'], $kataKunci) !== false
    );

    if ($cocokKategori && $cocokKataKunci) {
        $pengumumanTampil[] = $item;
    }
}

// ------------------------------------------------------------------
// 3. FUNGSI BANTUAN SEDERHANA
// ------------------------------------------------------------------
// Mengubah tanggal "2026-12-21" menjadi "21 Desember 2026"
function formatTanggalIndonesia($tanggalIso)
{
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

    $waktu = strtotime($tanggalIso);
    if (!$waktu) {
        return $tanggalIso;
    }

    return date('j', $waktu) . ' ' . $namaBulan[(int) date('n', $waktu)] . ' ' . date('Y', $waktu);
}

// Menentukan warna label sesuai kategori
function warnaKategori($kategori)
{
    if ($kategori === 'Akademik') {
        return 'bg-indigo-50 text-indigo-700 border-indigo-200';
    } elseif ($kategori === 'Tugas') {
        return 'bg-amber-50 text-amber-800 border-amber-200';
    } elseif ($kategori === 'Acara') {
        return 'bg-emerald-50 text-emerald-700 border-emerald-200';
    } else {
        return 'bg-slate-100 text-slate-700 border-slate-200';
    }
}
?>

<!-- Judul Halaman -->
<section class="mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <span class="inline-block px-3 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-semibold mb-3">
            Papan Informasi &middot; <span class="text-amber-700"></span>
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Pengumuman Kelas</h1>
        <p class="mt-2 text-sm sm:text-base text-slate-600 max-w-2xl">
            Temukan informasi terbaru seputar perkuliahan, tugas, acara, dan keperluan umum Kelas 01 Angkatan 2026. Gunakan filter kategori atau pencarian di bawah ini.
        </p>

        <!-- Form Pencarian dan Dropdown Kategori (metode GET) -->
        <form action="pengumuman.php" method="GET" class="mt-6 grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-6">
                <label for="cari-pengumuman" class="sr-only">Cari pengumuman</label>
                <input
                    id="cari-pengumuman"
                    type="text"
                    name="cari"
                    value="<?php echo htmlspecialchars($kataKunci, ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="Cari judul atau isi pengumuman..."
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                >
            </div>

            <div class="sm:col-span-3">
                <label for="filter-kategori" class="sr-only">Filter kategori</label>
                <select
                    id="filter-kategori"
                    name="kategori"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                >
                    <option value="">Semua Kategori</option>
                    <?php foreach ($kategoriPengumuman as $kategori): ?>
                        <option
                            value="<?php echo htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8'); ?>"
                            <?php echo ($kategoriDipilih === $kategori) ? 'selected' : ''; ?>
                        >
                            <?php echo htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="sm:col-span-3 flex gap-2">
                <button
                    type="submit"
                    class="flex-1 px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition"
                >
                    Terapkan
                </button>
                <?php if ($kategoriDipilih !== '' || $kataKunci !== ''): ?>
                    <a
                        href="pengumuman.php"
                        class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition text-center"
                    >
                        Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <!-- Tombol Filter Cepat per Kategori -->
        <div class="mt-4 flex flex-wrap gap-2">
            <?php
            // Tombol "Semua" (tetap mempertahankan kata kunci pencarian jika ada)
            $urlSemua = 'pengumuman.php';
            if ($kataKunci !== '') {
                $urlSemua .= '?' . http_build_query(['cari' => $kataKunci]);
            }
            $kelasSemua = ($kategoriDipilih === '')
                ? 'bg-indigo-600 text-white border-indigo-600'
                : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50';
            ?>
            <a
                href="<?php echo htmlspecialchars($urlSemua, ENT_QUOTES, 'UTF-8'); ?>"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition <?php echo $kelasSemua; ?>"
            >
                Semua
            </a>

            <?php foreach ($kategoriPengumuman as $kategori): ?>
                <?php
                // Susun parameter URL agar kategori & pencarian bisa berjalan bersamaan
                $params = ['kategori' => $kategori];
                if ($kataKunci !== '') {
                    $params['cari'] = $kataKunci;
                }
                $urlKategori = 'pengumuman.php?' . http_build_query($params);
                $kelasTombol = ($kategoriDipilih === $kategori)
                    ? 'bg-indigo-600 text-white border-indigo-600'
                    : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50';
                ?>
                <a
                    href="<?php echo htmlspecialchars($urlKategori, ENT_QUOTES, 'UTF-8'); ?>"
                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition <?php echo $kelasTombol; ?>"
                >
                    <?php echo htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8'); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Info Jumlah Hasil -->
<div class="flex flex-wrap items-center justify-between gap-2 mb-4 px-1">
    <p class="text-sm text-slate-600">
        Menampilkan <strong><?php echo count($pengumumanTampil); ?></strong> dari <strong><?php echo count($daftarPengumuman); ?></strong> pengumuman
        <?php if ($kategoriDipilih !== ''): ?>
            pada kategori <strong><?php echo htmlspecialchars($kategoriDipilih, ENT_QUOTES, 'UTF-8'); ?></strong>
        <?php endif; ?>
        <?php if ($kataKunci !== ''): ?>
            dengan kata kunci &ldquo;<strong><?php echo htmlspecialchars($kataKunci, ENT_QUOTES, 'UTF-8'); ?></strong>&rdquo;
        <?php endif; ?>
    </p>
</div>

<!-- Daftar Kartu Pengumuman -->
<?php if (empty($pengumumanTampil)): ?>
    <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center">
        <p class="text-base font-bold text-slate-800">Tidak ada pengumuman yang cocok</p>
        <p class="text-sm text-slate-500 mt-1">
            Coba ubah kategori atau gunakan kata kunci pencarian yang lebih singkat.
        </p>
        <a
            href="pengumuman.php"
            class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition"
        >
            Lihat Semua Pengumuman
        </a>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 gap-4">
        <?php foreach ($pengumumanTampil as $item): ?>
            <article class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm hover:border-indigo-300 transition">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold border <?php echo warnaKategori($item['kategori']); ?>">
                            <?php echo htmlspecialchars($item['kategori'], ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                        <?php if ($item['penting'] === true): ?>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-200">
                                Penting
                            </span>
                        <?php endif; ?>
                    </div>
                    <time class="text-xs font-medium text-slate-500" datetime="<?php echo htmlspecialchars($item['tanggal'], ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars(formatTanggalIndonesia($item['tanggal']), ENT_QUOTES, 'UTF-8'); ?>
                    </time>
                </div>

                <h2 class="text-lg font-bold text-slate-900">
                    <?php echo htmlspecialchars($item['judul'], ENT_QUOTES, 'UTF-8'); ?>
                </h2>

                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                    <?php echo htmlspecialchars($item['ringkasan'], ENT_QUOTES, 'UTF-8'); ?>
                </p>

                <!-- Elemen details/summary bawaan HTML (bisa buka-tutup tanpa JavaScript!) -->
                <details class="mt-4 group">
                    <summary class="inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-600 hover:text-indigo-700 cursor-pointer select-none list-none [&::-webkit-details-marker]:hidden">
                        <span>Baca selengkapnya</span>
                        <span class="text-xs transition group-open:rotate-180">&#9660;</span>
                    </summary>
                    <div class="mt-3 pt-3 border-t border-slate-100 text-sm text-slate-700 leading-relaxed break-words">
                        <?php echo htmlspecialchars($item['isi'], ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                </details>

                <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500">
                    Oleh: <strong class="font-medium text-slate-700"><?php echo htmlspecialchars($item['penulis'], ENT_QUOTES, 'UTF-8'); ?></strong>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php
require_once 'includes/footer.php';
?>
