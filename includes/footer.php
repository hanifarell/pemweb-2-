    </main>

    <!-- Footer website -->
    <footer class="bg-white  border-slate-200 ">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <!-- Kolom 1: Identitas Kelas -->
                <div>
                    <div class="flex items-center gap-2.5 mb-3">
                        <div class="w-8 h-8 shrink-0 rounded-lg bg-emerald-500 text-white font-bold text-sm flex items-center justify-center">
                            RS
                        </div>
                        <span class="text-base font-bold text-slate-900">Ruang Suara</span>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Adalah portal informasi dan ruang komunikasi resmi kelas 01.
                        Program Studi Contoh Sistem Informasi — STT Terpadu Nurul Fikri.
                    </p>
                </div>

               

                <!-- Kolom 3: Info Akademik Singkat -->
                <div>
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3">Informasi Kelas</h2>
                    <!-- [DATA CONTOH] Ganti sesuai informasi kelas asli -->
                    <ul class="space-y-2 text-sm text-slate-600">
                        <li>Tahun Angkatan: <span >2026</span></li>
                        <li>Semester Aktif: <span >Semester 1</span></li>
                    </ul>
                </div>
            </div>

            <!-- hak cipta -->
            <div class="border-t border-slate-200 mt-8 pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                <p>&copy; <?php echo date('Y'); ?> Ruang Suara — Kelompok 8.</p>
                <p>Dibuat untuk project UAS Pemrograman Web dengan PHP & Tailwind CSS.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript sederhana untuk tombol hamburger menu di layar HP -->
    <script>
        const tombolMenu = document.getElementById('tombol-menu-mobile');
        const menuMobile = document.getElementById('menu-mobile');
        const ikonBuka = document.getElementById('ikon-buka');
        const ikonTutup = document.getElementById('ikon-tutup');

        if (tombolMenu && menuMobile) {
            tombolMenu.addEventListener('click', function () {
                // Tambah/hapus class "hidden" untuk menampilkan atau menyembunyikan menu
                const sedangTertutup = menuMobile.classList.contains('hidden');
                menuMobile.classList.toggle('hidden');
                ikonBuka.classList.toggle('hidden');
                ikonTutup.classList.toggle('hidden');
                tombolMenu.setAttribute('aria-expanded', sedangTertutup ? 'true' : 'false');
            });
        }
    </script>
</body>
</html>
