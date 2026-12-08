<?php
$identitas  = $profilKampus ?? $profilSekolah ?? $identitas ?? [];
$namaKampus = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';
$fileLogo   = trim((string)($identitas['logo'] ?? $identitas['logo_kampus'] ?? ''));

if ($fileLogo !== '') {
    if (str_starts_with($fileLogo, 'http://') || str_starts_with($fileLogo, 'https://')) {
        $faviconUrl = $fileLogo;
    } elseif (is_file(FCPATH . ltrim($fileLogo, '/'))) {
        $faviconUrl = base_url(ltrim($fileLogo, '/'));
    } elseif (is_file(FCPATH . 'uploads/profil/' . $fileLogo)) {
        $faviconUrl = base_url('uploads/profil/' . $fileLogo);
    } elseif (is_file(FCPATH . 'uploads/identitas/' . $fileLogo)) {
        $faviconUrl = base_url('uploads/identitas/' . $fileLogo);
    } elseif (is_file(FCPATH . 'uploads/logo/' . $fileLogo)) {
        $faviconUrl = base_url('uploads/logo/' . $fileLogo);
    } else {
        $faviconUrl = base_url('uploads/profil/' . $fileLogo);
    }
} else {
    $faviconUrl = is_file(FCPATH . 'assets/images/logo-stai.png')
        ? base_url('assets/images/logo-stai.png')
        : 'https://ui-avatars.com/api/?name=STAI&background=f59e0b&color=022c22&bold=true';
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? $namaKampus . ' — Portal Akademik & PMB') ?></title>
    <link rel="icon" type="image/png" href="<?= esc($faviconUrl) ?>">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js + Plugin Collapse -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <?= $this->renderSection('head') ?>
</head>

<body class="bg-slate-50 text-slate-800 antialiased selection:bg-emerald-700 selection:text-amber-300 flex flex-col min-h-screen">

    <!-- Header & Navigasi -->
    <?= $this->include('pages/layout/header') ?>

    <!-- Konten Utama Halaman (Wajib w-full agar section di dalamnya bisa mx-auto) -->
    <main class="flex-1 w-full">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <?= $this->include('pages/layout/footer') ?>

</body>

</html>