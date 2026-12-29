<?php
// Mengatur zona waktu ke WIB (Asia/Jakarta) untuk semua halaman
date_default_timezone_set('Asia/Jakarta');

// Nilai bawaan jika halaman belum menentukan judul atau menu aktif
if (!isset($judulHalaman)) {
    $judulHalaman = '';
}
if (!isset($halamanAktif)) {
    $halamanAktif = 'home';
}

// Daftar menu navigasi 
$daftarMenu = [
    ['id' => 'home',       'label' => 'Home',           'url' => 'index.php'],
    ['id' => 'about',      'label' => 'About Us',       'url' => 'about.php'],
    ['id' => 'pengumuman', 'label' => 'Pengumuman',     'url' => 'pengumuman.php'],
    ['id' => 'aspirasi',   'label' => 'Ruang Aspirasi', 'url' => 'aspirasi.php'],
    ['id' => 'contact',    'label' => 'Contact Us',     'url' => 'contact.php'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Judul halaman dilindungi htmlspecialchars() agar aman -->
    <title><?php echo htmlspecialchars($judulHalaman, ENT_QUOTES, 'UTF-8'); ?> - Ruang Suara</title>
<!DOCTYPE html>
<html lang="id">
<head>
    
    

    <!-- Tailwind CSS lewat CDN  -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font tulisan -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Pengaturan font untuk Tailwind -->
    <script>
        tailwind.config = {
            theme: {extend: {fontFamily: {sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'], } }}}
    </script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen flex flex-col">

    <!-- Navbar utama  -->
    <header class="bg-white/95 backdrop-blur border-b border-slate-200 sticky top-0 z-50">
        <nav class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                <!-- Logo & Nama Kelas -->
                <a href="index.php" class="flex items-center gap-3 group shrink-0">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-emerald-500 text-white font-extrabold text-lg flex items-center justify-center shadow-sm group-hover:bg-emerald-700 transition">
                        RS
                    </div>
                    <div class="leading-tight">
                        <span class="block text-base font-bold text-slate-900 whitespace-nowrap">Ruang Suara</span>
                        <span class="block text-xs text-slate-500 whitespace-nowrap">Angkatan 2026</span>
                    </div>
                </a>

                <!-- Menu Desktop -->
                <ul class="hidden md:flex items-center gap-1">
                    <?php foreach ($daftarMenu as $menu): ?>
                        <?php
                        // Cek apakah menu ini sedang dibuka oleh pengguna
                        $sedangAktif = ($halamanAktif === $menu['id']);
                        $kelasLink = $sedangAktif
                            ? 'bg-emerald-50 text-emerald-700 font-semibold'
                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 font-medium';
                        ?>
                        <li>
                            <a
                                href="<?php echo htmlspecialchars($menu['url'], ENT_QUOTES, 'UTF-8'); ?>"
                                class="px-3 lg:px-3.5 py-2 rounded-lg text-sm whitespace-nowrap transition <?php echo $kelasLink; ?>"
                                <?php echo $sedangAktif ? 'aria-current="page"' : ''; ?>
                            >
                                <?php echo htmlspecialchars($menu['label'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <!-- Tombol Hamburger untuk HP  -->
                <button
                    id="tombol-menu-mobile"
                    type="button"
                    class="md:hidden shrink-0 inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                    aria-controls="menu-mobile"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi"
                >
                    <!-- Ikon garis tiga (hamburger) -->
                    <svg id="ikon-buka" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <!-- Ikon silang (tutup) -->
                    <svg id="ikon-tutup" class="w-6 h-6 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Menu Mobile (awalnya tersembunyi, muncul saat hamburger diklik) -->
            <div id="menu-mobile" class="hidden md:hidden pb-4 pt-2 border-t border-slate-100">
                <ul class="space-y-1">
                    <?php foreach ($daftarMenu as $menu): ?>
                        <?php
                        $sedangAktif = ($halamanAktif === $menu['id']);
                        $kelasLinkMobile = $sedangAktif
                            ? 'bg-emerald-50 text-emerald-700 font-semibold border-l-4 border-emerald-600'
                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 font-medium border-l-4 border-transparent';
                        ?>
                        <li>
                            <a
                                href="<?php echo htmlspecialchars($menu['url'], ENT_QUOTES, 'UTF-8'); ?>"
                                class="block px-3 py-2.5 rounded-r-lg text-sm transition <?php echo $kelasLinkMobile; ?>"
                                <?php echo $sedangAktif ? 'aria-current="page"' : ''; ?>
                            >
                                <?php echo htmlspecialchars($menu['label'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Area isi utama halaman  -->
    <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
