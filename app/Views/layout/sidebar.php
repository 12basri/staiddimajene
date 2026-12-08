<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-40 w-64 bg-kampus-sidebar text-white transition-transform duration-300 md:translate-x-0 md:sticky md:top-0 flex flex-col justify-between shadow-xl shrink-0 h-screen">

    <div class="flex flex-col flex-1 min-h-0 overflow-hidden">
        <!-- Logo / Brand Header -->
        <div class="h-20 flex items-center px-6 border-b border-white/10 bg-black/20 shrink-0">
            <div class="flex items-center space-x-3">
                <img src="<?= base_url('assets/images/logo-stai.png') ?>" alt="Logo STAI DDI Majene" class="w-10 h-10 object-contain drop-shadow">
                <div>
                    <h2 class="font-bold text-sm tracking-wide leading-tight text-white">STAI DDI</h2>
                    <p class="text-[10px] tracking-wider text-amber-400 font-semibold uppercase">MAJENE</p>
                </div>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-4 space-y-1.5 text-sm font-medium overflow-y-auto custom-scrollbar">

            <!-- Dashboard -->
            <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition <?= url_is('admin/dashboard') ? 'bg-emerald-600/30 border border-emerald-400/30 text-white font-semibold' : 'text-slate-200 hover:bg-kampus-sidebarHover hover:text-white' ?>">
                <svg class="w-5 h-5 <?= url_is('admin/dashboard') ? 'text-amber-400' : 'text-emerald-300/70' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- Profil Kampus (Dropdown) -->
            <div x-data="{ open: <?= (url_is('admin/profil*') || url_is('admin/pejabat*')) ? 'true' : 'false' ?> }">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 rounded-lg text-slate-200 hover:bg-kampus-sidebarHover hover:text-white transition <?= (url_is('admin/profil*') || url_is('admin/pejabat*')) ? 'bg-white/10 text-white font-semibold' : '' ?>">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5 <?= (url_is('admin/profil*') || url_is('admin/pejabat*')) ? 'text-amber-400' : 'text-emerald-300/70' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span>Profil Kampus</span>
                    </div>
                    <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open" x-collapse class="pl-11 pr-4 py-1 space-y-1 text-xs text-emerald-100/80">
                    <a href="<?= base_url('admin/profil/identitas') ?>" class="block py-2 hover:text-white transition <?= url_is('admin/profil/identitas') ? 'text-amber-400 font-semibold' : '' ?>">Identitas &amp; Sambutan</a>
                    <a href="<?= base_url('admin/profil/visi-misi') ?>" class="block py-2 hover:text-white transition <?= url_is('admin/profil/visi-misi') ? 'text-amber-400 font-semibold' : '' ?>">Visi, Misi &amp; Tujuan</a>
                    <a href="<?= base_url('admin/pejabat') ?>" class="block py-2 hover:text-white transition <?= url_is('admin/pejabat*') ? 'text-amber-400 font-semibold' : '' ?>">Struktur Pejabat</a>
                    <a href="<?= base_url('admin/profil/dosen') ?>" class="block py-2 hover:text-white transition <?= url_is('admin/profil/dosen*') ? 'text-amber-400 font-semibold' : '' ?>">Dosen &amp; Tendik</a>
                    <a href="<?= base_url('admin/profil/lembaga') ?>" class="block py-2 hover:text-white transition <?= url_is('admin/profil/lembaga*') ? 'text-amber-400 font-semibold' : '' ?>">Lembaga &amp; Unit (LPM/LPPM)</a>
                    <a href="<?= base_url('admin/profil/fasilitas') ?>" class="block py-2 hover:text-white transition <?= url_is('admin/profil/fasilitas*') ? 'text-amber-400 font-semibold' : '' ?>">Sarana &amp; Prasarana</a>
                </div>
            </div>

            <!-- Program Studi -->
            <a href="<?= base_url('admin/prodi') ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition <?= url_is('admin/prodi*') ? 'bg-emerald-600/30 border border-emerald-400/30 text-white font-semibold' : 'text-slate-200 hover:bg-kampus-sidebarHover hover:text-white' ?>">
                <svg class="w-5 h-5 <?= url_is('admin/prodi*') ? 'text-amber-400' : 'text-emerald-300/70' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                </svg>
                <span>Program Studi</span>
            </a>

            <!-- PMB Online -->
            <a href="<?= base_url('admin/pmb') ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition <?= url_is('admin/pmb*') ? 'bg-emerald-600/30 border border-emerald-400/30 text-white font-semibold' : 'text-slate-200 hover:bg-kampus-sidebarHover hover:text-white' ?>">
                <svg class="w-5 h-5 <?= url_is('admin/pmb*') ? 'text-amber-400' : 'text-emerald-300/70' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                <span>Data PMB</span>
            </a>

            <!-- Kemahasiswaan & Kerja Sama (Dropdown) -->
            <div x-data="{ open: <?= (url_is('admin/ukm*') || url_is('admin/prestasi*') || url_is('admin/mitra*')) ? 'true' : 'false' ?> }">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 rounded-lg text-slate-200 hover:bg-kampus-sidebarHover hover:text-white transition <?= (url_is('admin/ukm*') || url_is('admin/prestasi*') || url_is('admin/mitra*')) ? 'bg-white/10 text-white font-semibold' : '' ?>">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5 <?= (url_is('admin/ukm*') || url_is('admin/prestasi*') || url_is('admin/mitra*')) ? 'text-amber-400' : 'text-emerald-300/70' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                        <span>Kemahasiswaan &amp; Mitra</span>
                    </div>
                    <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open" x-collapse class="pl-11 pr-4 py-1 space-y-1 text-xs text-emerald-100/80">
                    <a href="<?= base_url('admin/ukm') ?>" class="block py-2 hover:text-white transition <?= url_is('admin/ukm*') ? 'text-amber-400 font-semibold' : '' ?>">ORMAWA &amp; UKM</a>
                    <a href="<?= base_url('admin/prestasi') ?>" class="block py-2 hover:text-white transition <?= url_is('admin/prestasi*') ? 'text-amber-400 font-semibold' : '' ?>">Prestasi Mahasiswa</a>
                    <a href="<?= base_url('admin/mitra') ?>" class="block py-2 hover:text-white transition <?= url_is('admin/mitra*') ? 'text-amber-400 font-semibold' : '' ?>">Mitra Kerja Sama</a>
                </div>
            </div>

            <!-- Berita & Artikel -->
            <a href="<?= base_url('admin/berita') ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition <?= url_is('admin/berita*') ? 'bg-emerald-600/30 border border-emerald-400/30 text-white font-semibold' : 'text-slate-200 hover:bg-kampus-sidebarHover hover:text-white' ?>">
                <svg class="w-5 h-5 <?= url_is('admin/berita*') ? 'text-amber-400' : 'text-emerald-300/70' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
                <span>Berita &amp; Artikel</span>
            </a>

            <!-- Pengumuman -->
            <a href="<?= base_url('admin/pengumuman') ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition <?= url_is('admin/pengumuman*') ? 'bg-emerald-600/30 border border-emerald-400/30 text-white font-semibold' : 'text-slate-200 hover:bg-kampus-sidebarHover hover:text-white' ?>">
                <svg class="w-5 h-5 <?= url_is('admin/pengumuman*') ? 'text-amber-400' : 'text-emerald-300/70' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                </svg>
                <span>Pengumuman</span>
            </a>

            <!-- Media & Tampilan (Dropdown: Galeri, Slider, Banner) -->
            <div x-data="{ open: <?= (url_is('admin/galeri*') || url_is('admin/slider*') || url_is('admin/banner*')) ? 'true' : 'false' ?> }">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 rounded-lg text-slate-200 hover:bg-kampus-sidebarHover hover:text-white transition <?= (url_is('admin/galeri*') || url_is('admin/slider*') || url_is('admin/banner*')) ? 'bg-white/10 text-white font-semibold' : '' ?>">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5 <?= (url_is('admin/galeri*') || url_is('admin/slider*') || url_is('admin/banner*')) ? 'text-amber-400' : 'text-emerald-300/70' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Media &amp; Tampilan</span>
                    </div>
                    <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open" x-collapse class="pl-11 pr-4 py-1 space-y-1 text-xs text-emerald-100/80">
                    <a href="<?= base_url('admin/galeri') ?>" class="block py-2 hover:text-white transition <?= url_is('admin/galeri*') ? 'text-amber-400 font-semibold' : '' ?>">Galeri Foto &amp; Video</a>
                    <a href="<?= base_url('admin/slider') ?>" class="block py-2 hover:text-white transition <?= url_is('admin/slider*') ? 'text-amber-400 font-semibold' : '' ?>">Slider Beranda</a>
                    <a href="<?= base_url('admin/banner') ?>" class="block py-2 hover:text-white transition <?= url_is('admin/banner*') ? 'text-amber-400 font-semibold' : '' ?>">Banner Informasi</a>
                </div>
            </div>

            <!-- Dokumen & Unduhan -->
            <a href="<?= base_url('admin/dokumen-arsip') ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition <?= (url_is('admin/dokumen-arsip*') || url_is('admin/dokumen*')) ? 'bg-emerald-600/30 border border-emerald-400/30 text-white font-semibold' : 'text-slate-200 hover:bg-kampus-sidebarHover hover:text-white' ?>">
                <svg class="w-5 h-5 <?= (url_is('admin/dokumen-arsip*') || url_is('admin/dokumen*')) ? 'text-amber-400' : 'text-emerald-300/70' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2m-4-1v8m0 0l3-3m-3 3L9 8m-5 5h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293h3.172a1 1 0 01.707-.293l2.414-2.414a1 1 0 01.707-.293H20" />
                </svg>
                <span>Pusat Unduhan</span>
            </a>

            <!-- Manajemen Pengguna (Khusus Super Admin) -->
            <?php if ((session()->get('role') ?? session()->get('level')) === 'Super Admin') : ?>
                <a href="<?= base_url('admin/users') ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition <?= url_is('admin/users*') ? 'bg-emerald-600/30 border border-emerald-400/30 text-white font-semibold' : 'text-slate-200 hover:bg-kampus-sidebarHover hover:text-white' ?>">
                    <svg class="w-5 h-5 <?= url_is('admin/users*') ? 'text-amber-400' : 'text-emerald-300/70' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>Manajemen User</span>
                </a>
            <?php endif; ?>

        </nav>
    </div>

    <!-- Red Logout Button -->
    <div class="p-4 border-t border-white/10 bg-kampus-sidebar shrink-0">
        <a href="<?= base_url('logout') ?>" class="w-full flex items-center justify-center space-x-2 py-3 px-4 bg-kampus-red hover:bg-red-700 text-white font-medium text-sm rounded-xl transition shadow-md">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
            <span>Keluar</span>
        </a>
    </div>

</aside>