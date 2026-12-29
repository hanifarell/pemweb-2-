<?php
// Judul dan penanda menu aktif untuk header.php
$judulHalaman = 'Contact Us';
$halamanAktif = 'contact';

// Memanggil header dan data anggota/pengurus (TANPA database)
require_once 'includes/header.php';
require_once 'data/anggota.php';

// ------------------------------------------------------------------
// 1. PENGATURAN NOMOR WHATSAPP UTAMA (MUDAH DIGANTI)
// ------------------------------------------------------------------
// [GANTI] Ganti nilai di bawah dengan nomor WhatsApp asli (format 628..., tanpa tanda + atau spasi)
// Contoh format asli: '6281234567890'
$nomorWaUtama = '628XXXXXXXXXX';

// Ambil daftar pengurus inti dari data/anggota.php
$daftarPengurus = [];
foreach ($daftarAnggota as $anggota) {
    if ($anggota['is_pengurus'] === true) {
        $daftarPengurus[] = $anggota;
    }
}

// Pilihan subjek pesan
$daftarSubjek = [
    'Tanya Tugas & Kuliah',
    'Izin Tidak Hadir',
    'Koordinasi Acara Kelas',
    'Informasi Kas Kelas',
    'Lainnya',
];

// Variabel awal untuk form & hasil WhatsApp
$daftarError = [];
$nilaiNama = '';
$nilaiEmail = '';
$nilaiTujuan = 'umum';
$nilaiSubjek = 'Tanya Tugas & Kuliah';
$nilaiPesan = '';

$linkWhatsApp = '';
$ringkasanPesan = '';
$nomorTargetTampil = $nomorWaUtama;
$nomorMasihContoh = true;

// Fungsi sederhana untuk mengecek apakah nomor sudah berupa angka asli (bukan placeholder XXX)
function apakahNomorWaValid($nomor)
{
    return preg_match('/^628[0-9]{7,13}$/', $nomor) === 1;
}

// Fungsi aman menghitung panjang karakter (mendukung huruf UTF-8/emoji jika mbstring aktif)
function panjangTeks($teks)
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($teks, 'UTF-8');
    }
    return strlen($teks);
}

// ------------------------------------------------------------------
// 2. PROSES VALIDASI FORM PESAN (METODE POST)
// ------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pastikan setiap input bertipe string agar aman dari TypeError di PHP 8
    $nilaiNama   = (isset($_POST['nama']) && is_string($_POST['nama'])) ? trim($_POST['nama']) : '';
    $nilaiEmail  = (isset($_POST['email']) && is_string($_POST['email'])) ? trim($_POST['email']) : '';
    $nilaiTujuan = (isset($_POST['tujuan']) && is_string($_POST['tujuan'])) ? trim($_POST['tujuan']) : 'umum';
    $nilaiSubjek = (isset($_POST['subjek']) && is_string($_POST['subjek'])) ? trim($_POST['subjek']) : '';
    $nilaiPesan  = (isset($_POST['pesan']) && is_string($_POST['pesan'])) ? trim($_POST['pesan']) : '';

    // Validasi nama
    if ($nilaiNama === '') {
        $daftarError[] = 'Nama pengirim wajib diisi.';
    } elseif (panjangTeks($nilaiNama) < 2) {
        $daftarError[] = 'Nama pengirim minimal 2 karakter.';
    }

    // Validasi email
    if ($nilaiEmail === '') {
        $daftarError[] = 'Alamat email wajib diisi.';
    } elseif (!filter_var($nilaiEmail, FILTER_VALIDATE_EMAIL)) {
        $daftarError[] = 'Format alamat email belum benar (contoh: nama@email.com).';
    }

    // Validasi subjek
    if (!in_array($nilaiSubjek, $daftarSubjek, true)) {
        $daftarError[] = 'Silakan pilih subjek pesan yang tersedia.';
    }

    // Validasi isi pesan
    if ($nilaiPesan === '') {
        $daftarError[] = 'Isi pesan tidak boleh kosong.';
    } elseif (panjangTeks($nilaiPesan) < 10) {
        $daftarError[] = 'Isi pesan minimal 10 karakter.';
    } elseif (panjangTeks($nilaiPesan) > 1000) {
        $daftarError[] = 'Isi pesan maksimal 1000 karakter.';
    }

    // Tentukan nama & nomor tujuan berdasarkan pilihan dropdown pengurus
    $labelTujuan = 'Pengurus Kelas (Umum)';
    $nomorTujuan = $nomorWaUtama;

    if ($nilaiTujuan !== 'umum') {
        $ditemukan = false;
        foreach ($daftarPengurus as $pengurus) {
            if ($pengurus['nim'] === $nilaiTujuan) {
                $labelTujuan = $pengurus['jabatan'] . ' - ' . $pengurus['nama'];
                // Gunakan nomor pengurus jika tersedia, jika kosong pakai nomor utama
                $nomorTujuan = ($pengurus['whatsapp'] !== '') ? $pengurus['whatsapp'] : $nomorWaUtama;
                $ditemukan = true;
                break;
            }
        }
        if (!$ditemukan) {
            $nilaiTujuan = 'umum';
        }
    }

    // Jika tidak ada error, susun pesan dan buat tautan WhatsApp
    if (empty($daftarError)) {
        $ringkasanPesan =
            "Halo {$labelTujuan} KelasKu 01!\n\n" .
            "Nama: {$nilaiNama}\n" .
            "Email: {$nilaiEmail}\n" .
            "Subjek: {$nilaiSubjek}\n\n" .
            "Pesan:\n{$nilaiPesan}";

        $nomorTargetTampil = $nomorTujuan;
        $nomorMasihContoh = !apakahNomorWaValid($nomorTujuan);

        // urlencode() mengubah spasi dan baris baru agar aman di dalam URL WhatsApp
        $linkWhatsApp = 'https://wa.me/' . rawurlencode($nomorTujuan) . '?text=' . urlencode($ringkasanPesan);
    }
}
?>

<!-- Judul Halaman -->
<section class="mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <span class="inline-block px-3 py-1 rounded-full bg-amber-50 text-amber-800 text-xs font-semibold mb-3">
            Layanan Komunikasi 
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Contact Us</h1>
        <p class="mt-2 text-sm sm:text-base text-slate-600 max-w-3xl">
            Hubungi pengurus Kelas 01 Angkatan 2026 melalui daftar kontak di bawah atau kirim pesan lewat formulir untuk langsung diteruskan ke WhatsApp.
        </p>
    </div>
</section>

<!-- Grid Utama: Kontak Pengurus & Form Pesan WhatsApp -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Kolom Kiri: Daftar Kontak Pengurus -->
    <section class="lg:col-span-5 space-y-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">Kontak Pengurus Kelas</h2>
            <p class="text-xs text-slate-500 mt-1 mb-4">
                Gunakanlah untuk berkomunikasi <code class="px-1 py-0.5 rounded bg-slate-100 font-mono">DENGAN BAIK</code>.
            </p>

            <div class="space-y-3">
                <?php foreach ($daftarPengurus as $pengurus): ?>
                    <?php
                    $nomorPengurus = ($pengurus['whatsapp'] !== '') ? $pengurus['whatsapp'] : $nomorWaUtama;
                    $waValid = apakahNomorWaValid($nomorPengurus);
                    $pesanCepat = 'Halo ' . $pengurus['jabatan'] . ' SI01, saya ingin bertanya.';
                    $urlWaPengurus = 'https://wa.me/' . rawurlencode($nomorPengurus) . '?text=' . urlencode($pesanCepat);
                    ?>
                    <article class="rounded-xl border border-slate-200 p-4 hover:border-indigo-300 transition">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <span class="inline-block px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-xs font-bold mb-1">
                                    <?php echo htmlspecialchars($pengurus['jabatan'], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                                <h3 class="font-bold text-slate-900 text-sm break-words">
                                    <?php echo htmlspecialchars($pengurus['nama'], ENT_QUOTES, 'UTF-8'); ?>
                                </h3>
                            </div>
                        </div>

                        <ul class="mt-2.5 space-y-1 text-xs text-slate-600">
                            <li class="break-words">
                                Email:
                                <span class="font-medium text-slate-800 break-all">
                                    <?php echo htmlspecialchars($pengurus['email'], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            </li>
                            <li class="break-words">
                                WhatsApp:
                                <span class="font-medium text-slate-800">
                                    <?php echo htmlspecialchars($nomorPengurus, ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                                <?php if (!$waValid): ?>
                                    <span class="text-amber-600">(contoh)</span>
                                <?php endif; ?>
                            </li>
                        </ul>

                        <a
                            href="<?php echo htmlspecialchars($urlWaPengurus, ENT_QUOTES, 'UTF-8'); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            <?php if (!$waValid): ?>
                                onclick="return confirm('Nomor WhatsApp ini masih contoh (628XXXXXXXXXX). Tetap buka tautan?');"
                            <?php endif; ?>
                            class="mt-3 inline-flex w-full sm:w-auto items-center justify-center px-3.5 py-2 sm:py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition"
                        >
                            Chat WhatsApp &rarr;
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Tips Cara Ganti Nomor -->
        <div class="rounded-2xl bg-indigo-50 border border-indigo-100 p-5 text-xs text-indigo-900 leading-relaxed">
            <p class="font-bold mb-1">Cara mengganti nomor WhatsApp contoh:</p>
            <ol class="list-decimal list-inside space-y-1 text-indigo-800">
                <li>Ganti <code class="font-mono bg-white/70 px-1 rounded">Nomor Wa Utama</code> di bagian atas <code class="font-mono bg-white/70 px-1 rounded"></code>.</li>
                <li>Ganti nilai <code class="font-mono bg-white/70 px-1 rounded">'whatsapp'</code> pada pengurus di <code class="font-mono bg-white/70 px-1 rounded"></code>.</li>
                <li>Gunakan awalan <code class="font-mono bg-white/70 px-1 rounded">628...</code> tanpa tanda <code class="font-mono bg-white/70 px-1 rounded">+</code></li>
            </ol>
        </div>
    </section>

    <!-- Kolom Kanan: Form Pesan yang Diteruskan ke WhatsApp -->
    <section class="lg:col-span-7 lg:self-start lg:sticky lg:top-24">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900 mb-1">Kirim Pesan via WhatsApp</h2>
            <p class="text-xs text-slate-500 mb-5">
                Isi formulir di bawah. Setelah lolos validasi, pesan akan disiapkan untuk langsung dikirim lewat WhatsApp.
            </p>

            <!-- Pesan Error Validasi -->
            <?php if (!empty($daftarError)): ?>
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3.5 text-sm">
                    <p class="font-bold mb-1.5">Mohon perbaiki data berikut:</p>
                    <ul class="list-disc list-inside space-y-1">
                        <?php foreach ($daftarError as $error): ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Kotak Siap Kirim ke WhatsApp jika Validasi Berhasil -->
            <?php if ($linkWhatsApp !== ''): ?>
                <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 p-5">
                    <p class="font-bold text-emerald-900 text-sm">Pesan siap diteruskan ke WhatsApp!</p>
                    <p class="text-xs text-emerald-800 mt-1">
                        Tujuan nomor: <strong class="font-mono"><?php echo htmlspecialchars($nomorTargetTampil, ENT_QUOTES, 'UTF-8'); ?></strong>
                    </p>

                    <?php if ($nomorMasihContoh): ?>
                        <p class="mt-2 rounded-lg bg-amber-100 text-amber-900 px-3 py-2 text-xs">
                            <strong>Perhatian:</strong> Nomor WhatsApp masih berupa contoh (<code class="font-mono">628XXXXXXXXXX</code>). Ganti dengan nomor asli terlebih dahulu agar tautan membuka chat yang benar.
                        </p>
                    <?php endif; ?>

                    <div class="mt-3 rounded-xl bg-white border border-emerald-200 p-3.5 text-xs text-slate-700 leading-relaxed whitespace-pre-wrap break-words"><?php echo htmlspecialchars($ringkasanPesan, ENT_QUOTES, 'UTF-8'); ?></div>

                    <div class="mt-4 flex flex-col sm:flex-row flex-wrap gap-3">
                        <a
                            href="<?php echo htmlspecialchars($linkWhatsApp, ENT_QUOTES, 'UTF-8'); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex w-full sm:w-auto items-center justify-center px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700 transition shadow-sm"
                        >
                            Buka &amp; Kirim di WhatsApp &rarr;
                        </a>
                        <a
                            href="contact.php"
                            class="inline-flex w-full sm:w-auto items-center justify-center px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-700 font-semibold text-sm hover:bg-slate-50 transition"
                        >
                            Tulis Pesan Baru
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Formulir Pesan -->
            <form action="contact.php" method="POST" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="kontak-nama" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="kontak-nama"
                            type="text"
                            name="nama"
                            value="<?php echo htmlspecialchars($nilaiNama, ENT_QUOTES, 'UTF-8'); ?>"
                            placeholder="Nama kamu"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        >
                    </div>

                    <div>
                        <label for="kontak-email" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="kontak-email"
                            type="email"
                            name="email"
                            value="<?php echo htmlspecialchars($nilaiEmail, ENT_QUOTES, 'UTF-8'); ?>"
                            placeholder="nama@contoh.com"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        >
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="kontak-tujuan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Tujuan Pengurus
                        </label>
                        <select
                            id="kontak-tujuan"
                            name="tujuan"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        >
                            <option value="umum" <?php echo ($nilaiTujuan === 'umum') ? 'selected' : ''; ?>>
                                Pengurus Kelas (Umum)
                            </option>
                            <?php foreach ($daftarPengurus as $pengurus): ?>
                                <option
                                    value="<?php echo htmlspecialchars($pengurus['nim'], ENT_QUOTES, 'UTF-8'); ?>"
                                    <?php echo ($nilaiTujuan === $pengurus['nim']) ? 'selected' : ''; ?>
                                >
                                    <?php echo htmlspecialchars($pengurus['jabatan'] . ' - ' . $pengurus['nama'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="kontak-subjek" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Subjek Pesan
                        </label>
                        <select
                            id="kontak-subjek"
                            name="subjek"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        >
                            <?php foreach ($daftarSubjek as $subjek): ?>
                                <option
                                    value="<?php echo htmlspecialchars($subjek, ENT_QUOTES, 'UTF-8'); ?>"
                                    <?php echo ($nilaiSubjek === $subjek) ? 'selected' : ''; ?>
                                >
                                    <?php echo htmlspecialchars($subjek, ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="kontak-pesan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Isi Pesan <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="kontak-pesan"
                        name="pesan"
                        rows="5"
                        maxlength="1000"
                        placeholder="Tuliskan pesan yang ingin disampaikan kepada pengurus kelas..."
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 resize-y"
                    ><?php echo htmlspecialchars($nilaiPesan, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    <p class="text-xs text-slate-500 mt-1">Minimal 10 karakter, maksimal 1000 karakter.</p>
                </div>

                <button
                    type="submit"
                    class="w-full sm:w-auto px-6 py-3 rounded-xl bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700 transition shadow-sm"
                >
                    Siapkan Pesan ke WhatsApp
                </button>
            </form>
        </div>
    </section>
</div>

<?php
require_once 'includes/footer.php';
?>
