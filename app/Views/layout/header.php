<?php
try {
    $db = \Config\Database::connect();

    // 1. Ambil nama kampus dari tabel profil_kampus / identitas
    $identitasHeader = $profil ?? $identitas ?? [];
    if (empty($identitasHeader)) {
        foreach (['profil_kampus', 'identitas_kampus', 'identitas', 'profil'] as $tbl) {
            if ($db->tableExists($tbl)) {
                $identitasHeader = $db->table($tbl)->get()->getRowArray() ?? [];
                if (!empty($identitasHeader)) {
                    break;
                }
            }
        }
    }

    // 2. Sinkronkan data akun admin yang sedang login dengan tabel users/admin jika session belum lengkap
    $userId = session()->get('id_user') ?? session()->get('id_admin') ?? session()->get('id');
    $userDb = [];
    if (!empty($userId)) {
        foreach (['users', 'admin', 'pengguna', 'user'] as $tblUser) {
            if ($db->tableExists($tblUser)) {
                $fieldsUser = $db->getFieldNames($tblUser);
                $pkUser = in_array('id_user', $fieldsUser, true) ? 'id_user'
                    : (in_array('id_admin', $fieldsUser, true) ? 'id_admin' : ($fieldsUser[0] ?? 'id'));
                $userDb = $db->table($tblUser)->where($pkUser, $userId)->get()->getRowArray() ?? [];
                if (!empty($userDb)) {
                    break;
                }
            }
        }
    }
} catch (\Throwable $e) {
    $identitasHeader = $identitasHeader ?? [];
    $userDb          = [];
}

// Resolusi Nama Kampus (memisahkan kata terakhir agar diberi aksen warna emerald-700)
$namaInstansiFull = trim((string)($identitasHeader['nama_kampus'] ?? $identitasHeader['nama_sekolah'] ?? 'STAI DDI Majene'));
$partsNama        = explode(' ', $namaInstansiFull);
$kataAkhirNama    = count($partsNama) > 1 ? array_pop($partsNama) : '';
$kataAwalNama     = implode(' ', $partsNama);

// Resolusi Nama, Role & Foto Profil Admin
$namaUser = $userDb['nama_lengkap']
    ?? $userDb['nama']
    ?? $userDb['username']
    ?? session()->get('nama_lengkap')
    ?? session()->get('nama')
    ?? session()->get('username')
    ?? 'Administrator Kampus';

$roleUser = $userDb['role']
    ?? $userDb['level']
    ?? $userDb['jabatan']
    ?? session()->get('role')
    ?? session()->get('level')
    ?? 'Super Admin';

$fileFotoUser = trim((string)($userDb['foto'] ?? $userDb['avatar'] ?? session()->get('foto') ?? ''));
$urlFotoUser  = '';
if ($fileFotoUser !== '') {
    if (str_starts_with($fileFotoUser, 'http://') || str_starts_with($fileFotoUser, 'https://')) {
        $urlFotoUser = $fileFotoUser;
    } elseif (is_file(FCPATH . ltrim($fileFotoUser, '/'))) {
        $urlFotoUser = base_url(ltrim($fileFotoUser, '/'));
    } elseif (is_file(FCPATH . 'uploads/users/' . ltrim($fileFotoUser, '/'))) {
        $urlFotoUser = base_url('uploads/users/' . ltrim($fileFotoUser, '/'));
    } elseif (is_file(FCPATH . 'uploads/profil/' . ltrim($fileFotoUser, '/'))) {
        $urlFotoUser = base_url('uploads/profil/' . ltrim($fileFotoUser, '/'));
    }
}
?>

<header class="h-20 bg-white border-b border-slate-200/80 flex items-center justify-between px-6 md:px-8 shadow-sm">
    <!-- Left Title -->
    <div class="flex items-center space-x-4">
        <button @click="sidebarOpen = !sidebarOpen" class="md:hidden text-slate-600 hover:text-emerald-800 focus:outline-none transition" aria-label="Toggle Sidebar">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">
            <?php if ($kataAwalNama !== '') : ?>
                <?= esc($kataAwalNama) ?> <span class="text-emerald-700"><?= esc($kataAkhirNama) ?></span>
            <?php else : ?>
                <span class="text-emerald-700"><?= esc($namaInstansiFull) ?></span>
            <?php endif; ?>
        </h1>
    </div>

    <!-- Right Profile Section -->
    <div class="flex items-center space-x-5">
        <!-- Quick Link ke Portal Depan -->
        <a href="<?= base_url('/') ?>" target="_blank" rel="noopener noreferrer" title="Lihat Website Kampus"
            class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-700 text-emerald-700 hover:text-white border border-emerald-200/80 text-xs font-bold transition">
            <span>Lihat Situs</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
        </a>

        <!-- Notification Bell -->
        <button type="button" class="relative text-slate-400 hover:text-emerald-700 transition" title="Notifikasi">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 01-6 0v-1m6 0H9" />
            </svg>
            <span class="absolute top-0 right-0 w-2.5 h-2.5 bg-amber-500 rounded-full border-2 border-white"></span>
        </button>

        <!-- Profile Badge -->
        <div class="flex items-center space-x-3 pl-4 border-l border-slate-200">
            <?php if ($urlFotoUser !== '') : ?>
                <img src="<?= esc($urlFotoUser) ?>"
                    alt="<?= esc($namaUser) ?>"
                    class="w-10 h-10 rounded-full object-cover border-2 border-emerald-600/40 shadow"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div style="display:none" class="w-10 h-10 rounded-full bg-emerald-950 text-amber-400 border border-amber-500/40 items-center justify-center font-extrabold text-base shadow">
                    <?= strtoupper(substr($namaUser, 0, 1)) ?>
                </div>
            <?php else : ?>
                <div class="w-10 h-10 rounded-full bg-emerald-950 text-amber-400 border border-amber-500/40 flex items-center justify-center font-extrabold text-base shadow">
                    <?= strtoupper(substr($namaUser, 0, 1)) ?>
                </div>
            <?php endif; ?>

            <div class="hidden sm:block text-left leading-tight">
                <p class="text-sm font-bold text-slate-800"><?= esc($namaUser) ?></p>
                <p class="text-xs text-emerald-700 font-semibold capitalize"><?= esc($roleUser) ?></p>
            </div>
        </div>
    </div>
</header>