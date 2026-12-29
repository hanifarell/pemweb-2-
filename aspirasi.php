<?php
// session_start() WAJIB dipanggil paling atas sebelum ada output HTML
session_start();

// Atur zona waktu ke WIB agar jam kirim aspirasi selalu akurat
date_default_timezone_set('Asia/Jakarta');

// Daftar kategori aspirasi yang diizinkan
$kategoriAspirasi = [
    'Masukan Saran',
    'Fasilitas Kelas',
    'Tugas & Jadwal',
    'Kegiatan Kelas',
    'Lainnya',
];

// Siapkan wadah array di $_SESSION jika belum ada 
if (!isset($_SESSION['daftar_aspirasi']) || !is_array($_SESSION['daftar_aspirasi'])) {
    $_SESSION['daftar_aspirasi'] = [];
}

// Variabel awal untuk pesan dan nilai form
$daftarError = [];
$nilaiNama = '';
$nilaiKategori = 'Saran Kuliah';
$nilaiIsi = '';
$nilaiAnonim = false;

// Fungsi aman menghitung panjang karakter (mendukung huruf UTF-8/emoji jika mbstring aktif)
function panjangTeks($teks)
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($teks, 'UTF-8');
    }
    return strlen($teks);
}


// 1. PROSES FORM SAAT DIKIRIM 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = (isset($_POST['aksi']) && is_string($_POST['aksi'])) ? $_POST['aksi'] : 'kirim';

    // Jika pengguna menekan tombol "Kosongkan Daftar"
    if ($aksi === 'hapus_semua') {
        $_SESSION['daftar_aspirasi'] = [];
        $_SESSION['pesan_sukses'] = 'Semua aspirasi sementara pada sesi ini sudah dikosongkan.';
        // Redirect (pola PRG) agar tidak terkirim ulang saat refresh
        header('Location: aspirasi.php');
        exit;
    }

    // Ambil nilai dari form, pastikan bertipe string (cegah TypeError PHP 8), lalu trim()
    $nilaiAnonim   = isset($_POST['anonim']);
    $nilaiNama     = (isset($_POST['nama']) && is_string($_POST['nama'])) ? trim($_POST['nama']) : '';
    $nilaiKategori = (isset($_POST['kategori']) && is_string($_POST['kategori'])) ? trim($_POST['kategori']) : '';
    $nilaiIsi      = (isset($_POST['isi']) && is_string($_POST['isi'])) ? trim($_POST['isi']) : '';

    // Validasi nama (hanya wajib jika opsi anonim TIDAK dicentang)
    if ($nilaiAnonim) {
        $namaPengirim = 'Anonim';
    } else {
        if ($nilaiNama === '') {
            $daftarError[] = 'Nama wajib diisi, atau centang opsi "Kirim sebagai Anonim".';
        } elseif (panjangTeks($nilaiNama) < 2) {
            $daftarError[] = 'Nama minimal terdiri dari 2 karakter.';
        } elseif (panjangTeks($nilaiNama) > 60) {
            $daftarError[] = 'Nama maksimal 60 karakter.';
        }
        $namaPengirim = $nilaiNama;
    }

    // Validasi kategori harus termasuk daftar yang tersedia
    if (!in_array($nilaiKategori, $kategoriAspirasi, true)) {
        $daftarError[] = 'Silakan pilih kategori aspirasi yang valid.';
    }

    // Validasi isi aspirasi
    if ($nilaiIsi === '') {
        $daftarError[] = 'Isi aspirasi tidak boleh kosong.';
    } elseif (panjangTeks($nilaiIsi) < 10) {
        $daftarError[] = 'Isi aspirasi minimal 10 karakter agar pesan lebih jelas.';
    } elseif (panjangTeks($nilaiIsi) > 1000) {
        $daftarError[] = 'Isi aspirasi maksimal 1000 karakter.';
    }

    // Jika semua validasi lolos (tidak ada error)
    if (empty($daftarError)) {
        $aspirasiBaru = [
            'nama'     => $namaPengirim,
            'anonim'   => $nilaiAnonim,
            'kategori' => $nilaiKategori,
            'isi'      => $nilaiIsi,
            'waktu'    => date('d/m/Y H:i') . ' WIB',
        ];

        // array_unshift() menaruh data terbaru di urutan paling atas
        array_unshift($_SESSION['daftar_aspirasi'], $aspirasiBaru);

        // Simpan pesan sukses sementara (flash message) di $_SESSION
        $_SESSION['pesan_sukses'] = 'Terima kasih! Aspirasi kamu berhasil dikirim dan tersimpan sementara di sesi browser.';

        // Pola PRG (Post / Redirect / Get):
        // Setelah POST berhasil, arahkan ulang halaman dengan GET.
        // Tujuannya agar data TIDAK terkirim dua kali saat user menekan Refresh (F5).
        header('Location: aspirasi.php');
        exit;
    }
}

// Ambil pesan sukses dari $_SESSION lalu hapus agar hanya tampil sekali
$pesanSukses = '';
if (isset($_SESSION['pesan_sukses'])) {
    $pesanSukses = $_SESSION['pesan_sukses'];
    unset($_SESSION['pesan_sukses']);
}

// Ambil semua aspirasi yang tersimpan di $_SESSION
$daftarAspirasi = $_SESSION['daftar_aspirasi'];

// Judul dan menu aktif, lalu panggil header.php
$judulHalaman = 'Ruang Aspirasi';
$halamanAktif = 'aspirasi';
require_once 'includes/header.php';
?>

<!-- Judul Halaman -->
<section class="mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Ruang Aspirasi</h1>
        <p class="mt-2 text-sm sm:text-base text-slate-600 max-w-3xl">
            Kalian Punya masukan, ide kegiatan, atau keluhan soal fasilitas kelas? Sampaikan saja di ruang Aspirasi secara terbuka maupun anonim.
            Kami sementara menggunakan fungsi: <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs font-mono">$_SESSION</code> (tanpa database).
        </p>
    </div>
</section>

<!-- Pesan Berhasil (muncul sekali setelah redirect PRG) -->
<?php if ($pesanSukses !== ''): ?>
    <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 text-sm flex items-start gap-3">
        <span class="font-bold text-emerald-600" aria-hidden="true">&#10003;</span>
        <p><?php echo htmlspecialchars($pesanSukses, ENT_QUOTES, 'UTF-8'); ?></p>
    </div>
<?php endif; ?>



<!-- Grid Utama: Form Aspirasi & Daftar Aspirasi -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Kolom Kiri: Form Pengiriman Aspirasi -->
    <section class="lg:col-span-5 lg:self-start lg:sticky lg:top-24">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900 mb-1">Ayo kirim Aspirasi Kalian!</h2>
            <p class="text-xs text-slate-500 mb-5">Gunakan bahasa yang sopan ya Guys!!.</p>

            <form action="aspirasi.php" method="POST" class="space-y-4">
                <input type="hidden" name="aksi" value="kirim">

                <!-- Input Nama -->
                <div>
                    <label for="input-nama" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Nama Pengirim
                    </label>
                    <input
                        id="input-nama"
                        type="text"
                        name="nama"
                        maxlength="60"
                        value="<?php echo htmlspecialchars($nilaiNama, ENT_QUOTES, 'UTF-8'); ?>"
                        placeholder="Masukkan nama panggilan atau lengkap"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 disabled:bg-slate-100 disabled:text-slate-400"
                        <?php echo $nilaiAnonim ? 'disabled' : ''; ?>
                    >
                    
                </div>

                <!-- Pilihan Kategori -->
                <div>
                    <label for="input-kategori" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Kategori Aspirasi
                    </label>
                    <select
                        id="input-kategori"
                        name="kategori"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                    >
                        <?php foreach ($kategoriAspirasi as $kategori): ?>
                            <option
                                value="<?php echo htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8'); ?>"
                                <?php echo ($nilaiKategori === $kategori) ? 'selected' : ''; ?>
                            >
                                <?php echo htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Textarea Isi Aspirasi -->
                <div>
                    <label for="input-isi" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Isi Aspirasi 
                    </label>
                    <textarea
                        id="input-isi"
                        name="isi"
                        rows="5"
                        maxlength="1000"
                        placeholder="Tuliskan saran, ide, atau masukanmu untuk Ruang Suara..."
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 resize-y"
                    ><?php echo htmlspecialchars($nilaiIsi, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    <p class="text-xs text-slate-500 mt-1">Minimal 10 karakter, maksimal 1000 karakter.</p>
                </div>

                <!-- Tombol Kirim -->
                <button
                    type="submit"
                    class="w-full px-5 py-3 rounded-xl bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700 transition shadow-sm"
                >
                    Kirim Aspirasi
                </button>
            </form>
        </div>
    </section>

    <!-- Kolom Kanan: Daftar Aspirasi dari $_SESSION -->
    <section class="lg:col-span-7">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Daftar Aspirasi Masuk</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Total tersimpan di sesi ini: <strong><?php echo count($daftarAspirasi); ?></strong> aspirasi
                    </p>
                </div>

                <?php if (!empty($daftarAspirasi)): ?>
                    <form action="aspirasi.php" method="POST" onsubmit="return confirm('Kosongkan semua aspirasi sementara di sesi ini?');">
                        <input type="hidden" name="aksi" value="hapus_semua">
                        <button
                            type="submit"
                            class="px-3.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-red-50 hover:text-red-700 transition"
                        >
                            Kosongkan Daftar
                        </button>
                    </form>
                <?php endif; ?>
            </div>

           

            <?php if (empty($daftarAspirasi)): ?>
                <div class="rounded-xl bg-slate-50 border  <!-- Catatan Penyimpanan Sementara -->
            <div class="mb-5 rounded-xl bg-amber-50 border border-amber-200 px-4 py-2.5 text-xs text-amber-800">
                <strong>Info:</strong> Karena website ini tidak memakai database, aspirasi hanya disimpan sementara di <code class="font-mono">$_SESSION</code> dan akan hilang jika sesi/browser ditutup.
            </div> border-slate-300 p-10 text-center">
                    <p class="text-base font-bold text-slate-800">Belum ada aspirasi</p>
                    <p class="text-sm text-slate-500 mt-1">
                        Jadilah yang pertama menyampaikan masukan atau saran lewat formulir di samping!
                    </p>
                </div>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($daftarAspirasi as $aspirasi): ?>
                        <article class="rounded-xl border border-slate-200 p-4 hover:border-emerald-200 transition">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-sm text-slate-900 break-words">
                                        <?php echo htmlspecialchars($aspirasi['nama'], ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                  
                                </div>
                                
                            </div>

                            <!-- nl2br() menjaga baris baru (Enter), htmlspecialchars() mencegah kode berbahaya -->
                            <p class="text-sm text-slate-700 leading-relaxed break-words">
                                <?php echo nl2br(htmlspecialchars($aspirasi['isi'], ENT_QUOTES, 'UTF-8')); ?>
                            </p>

                            <p class="text-xs text-slate-400 mt-3">
                                Dikirim pada <?php echo htmlspecialchars($aspirasi['waktu'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>



<?php
require_once 'includes/footer.php';
?>
