<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Portal Humas & Redaksi - SMK YPPP Wonomulyo') ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800 antialiased" x-data="{ sidebarOpen: false }">

    <?php
    $uri = service('uri');
    $seg1 = $uri->getTotalSegments() >= 1 ? $uri->getSegment(1) : '';
    $seg2 = $uri->getTotalSegments() >= 2 ? $uri->getSegment(2) : '';
    $isDashboard = in_array($seg1, ['dasboard-humas', 'dashboard-humas'], true) || ($seg1 === 'humas' && $seg2 === 'dashboard');
    $isBerita    = ($seg1 === 'humas' && $seg2 === 'berita');
    ?>

    <div class="min-h-screen flex">

        <!-- Overlay Mobile -->
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/60 z-30 md:hidden"></div>

        <!-- SIDEBAR HUMAS -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-950 text-slate-300 flex flex-col transition-transform duration-200 ease-in-out md:translate-x-0 md:static md:inset-0">

            <!-- Brand Sidebar -->
            <div class="h-20 flex items-center gap-3 px-6 border-b border-slate-800/80">
                <div class="w-10 h-10 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center font-black text-base shadow-lg shadow-amber-500/20">
                    HR
                </div>
                <div>
                    <p class="text-sm font-extrabold text-white tracking-tight">RUANG REDAKSI</p>
                    <p class="text-[11px] text-amber-400 font-semibold">SMK YPPP Wonomulyo</p>
                </div>
            </div>

            <!-- Navigasi Menu -->
            <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto text-xs font-semibold">
                <p class="px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Menu Kontributor</p>

                <a href="<?= base_url('dasboard-humas') ?>"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition <?= $isDashboard ? 'bg-blue-700 text-white shadow-md shadow-blue-900/40' : 'text-slate-300 hover:bg-slate-900 hover:text-white' ?>">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Dashboard Humas</span>
                </a>

                <a href="<?= base_url('humas/berita') ?>"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition <?= $isBerita ? 'bg-blue-700 text-white shadow-md shadow-blue-900/40' : 'text-slate-300 hover:bg-slate-900 hover:text-white' ?>">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                    <span>Kontribusi Berita</span>
                </a>

                <div class="pt-4 mt-4 border-t border-slate-800/80 space-y-1.5">
                    <a href="<?= base_url('/') ?>" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-400 hover:bg-slate-900 hover:text-amber-400 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        <span>Lihat Website Publik</span>
                    </a>

                    <a href="<?= base_url('logout') ?>" onclick="return confirm('Keluar dari Ruang Redaksi?')" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-red-400 hover:bg-red-950/50 hover:text-red-300 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Keluar / Logout</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- KONTEN UTAMA -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Top Header -->
            <header class="h-20 bg-white border-b border-slate-200/80 flex items-center justify-between px-6 md:px-8 shadow-sm">
                <div class="flex items-center space-x-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="md:hidden text-slate-600 hover:text-slate-900 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-lg sm:text-xl font-bold text-slate-900">
                            Portal Humas <span class="text-blue-700">SMK YPPP</span>
                        </h1>
                        <p class="text-[11px] text-slate-400 hidden sm:block">Divisi Publikasi &amp; Kontribusi Berita Sekolah</p>
                    </div>
                </div>

                <!-- Profil User Login -->
                <div class="flex items-center space-x-3 pl-4 border-l border-slate-200">
                    <div class="w-10 h-10 rounded-full bg-slate-900 text-amber-400 border border-blue-600/30 flex items-center justify-center font-bold text-base shadow">
                        <?= strtoupper(substr(session()->get('nama_lengkap') ?? 'H', 0, 1)) ?>
                    </div>
                    <div class="hidden sm:block text-left leading-tight">
                        <p class="text-sm font-bold text-slate-800"><?= esc(session()->get('nama_lengkap') ?? 'Tim Humas') ?></p>
                        <p class="text-xs text-blue-700 font-semibold"><?= esc(session()->get('level') ?? 'Admin') ?> &bull; Kontributor</p>
                    </div>
                </div>
            </header>

            <!-- Isi Halaman -->
            <main class="flex-1 p-6 md:p-8">
                <?= $this->renderSection('content') ?>
            </main>

            <!-- Footer -->
            <footer class="py-4 px-6 md:px-8 bg-white border-t border-slate-200/70 text-xs text-slate-400 flex flex-col sm:flex-row justify-between items-center gap-2">
                <span>&copy; <?= date('Y') ?> SMK YPPP Wonomulyo &mdash; Portal Humas &amp; Redaksi.</span>
                <span>Akses Kontribusi Berita</span>
            </footer>
        </div>
    </div>

</body>

</html>