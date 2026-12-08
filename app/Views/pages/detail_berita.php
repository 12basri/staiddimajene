<?= $this->extend('pages/layout/main') ?>

<!-- Meta Tags untuk Share Sosial Media (WhatsApp, FB, Twitter/X) -->
<?= $this->section('head') ?>
<?php
try {
    $db = \Config\Database::connect();
    if (empty($identitas)) {
        $identitas = $profilKampus ?? $profilSekolah ?? ($db->table('profil_kampus')->get()->getRowArray() ?? []);
    }
} catch (\Throwable $e) {
    $identitas = $identitas ?? [];
}

$namaKampus = $identitas['nama_kampus'] ?? $identitas['nama_sekolah'] ?? 'STAI DDI Majene';

// Helper resolusi URL gambar berita
$resolveImgBerita = static function (?string $file): string {
    $raw = trim((string) $file);
    if ($raw === '') {
        return '';
    }
    if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
        return $raw;
    }
    if (is_file(FCPATH . ltrim($raw, '/'))) {
        return base_url(ltrim($raw, '/'));
    }
    return base_url('uploads/berita/' . ltrim($raw, '/'));
};

$gambarUtama = $resolveImgBerita($berita['gambar'] ?? '');
$shareImg    = $gambarUtama !== '' ? $gambarUtama : base_url('assets/images/default-share.jpg');
$shareDesc   = character_limiter(strip_tags($berita['isi'] ?? ''), 150);
?>
<!-- Open Graph Basic -->
<meta property="og:type" content="article" />
<meta property="og:site_name" content="<?= esc($namaKampus) ?>" />
<meta property="og:title" content="<?= esc($berita['judul'] ?? '') ?>" />
<meta property="og:description" content="<?= esc($shareDesc) ?>" />

<!-- Open Graph Image -->
<meta property="og:image" content="<?= esc($shareImg) ?>" />
<meta property="og:image:secure_url" content="<?= esc($shareImg) ?>" />
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:width" content="1200" />
<meta property="og:image:height" content="630" />
<meta property="og:url" content="<?= current_url() ?>" />

<!-- Twitter / X Card -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="<?= esc($berita['judul'] ?? '') ?>" />
<meta name="twitter:description" content="<?= esc($shareDesc) ?>" />
<meta name="twitter:image" content="<?= esc($shareImg) ?>" />
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
// Fallback berita terkini apabila controller belum mengirim $beritaTerkini
if (!isset($beritaTerkini)) {
    try {
        $db = \Config\Database::connect();
        $idSekarang = $berita['id_berita'] ?? $berita['id'] ?? 0;
        $qTerkini = $db->table('berita')->orderBy('tanggal', 'DESC')->limit(5);
        if (!empty($idSekarang)) {
            $pk = $db->fieldExists('id_berita', 'berita') ? 'id_berita' : 'id';
            $qTerkini->where($pk . ' !=', $idSekarang);
        }
        $beritaTerkini = $qTerkini->get()->getResultArray();
    } catch (\Throwable $e) {
        $beritaTerkini = [];
    }
}
?>

<div x-data="{ copied: false }" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- ================= KONTEN UTAMA BERITA ================= -->
        <article class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 lg:p-10 shadow-sm space-y-6">

            <!-- Breadcrumb -->
            <nav aria-label="Breadcrumb" class="text-xs font-semibold text-slate-500 flex flex-wrap items-center gap-2">
                <a href="<?= base_url('/') ?>" class="hover:text-emerald-700 transition">Beranda</a>
                <span>/</span>
                <a href="<?= base_url('berita') ?>" class="hover:text-emerald-700 transition">Berita</a>
                <span>/</span>
                <span class="text-slate-800 font-bold line-clamp-1"><?= esc($berita['judul'] ?? '') ?></span>
            </nav>

            <!-- Kategori, Judul & Meta Data -->
            <div class="space-y-3.5 border-b border-slate-100 pb-6">
                <?php if (!empty($berita['kategori'])) : ?>
                    <span class="inline-block px-3 py-1 rounded-lg bg-emerald-50 border border-emerald-200/70 text-emerald-700 text-[11px] font-bold uppercase tracking-wider">
                        <?= esc($berita['kategori']) ?>
                    </span>
                <?php endif; ?>

                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-tight">
                    <?= esc($berita['judul'] ?? '') ?>
                </h1>

                <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500 pt-1">
                    <?php if (!empty($berita['penulis'])) : ?>
                        <div class="flex items-center gap-1.5 font-bold text-amber-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span><?= esc($berita['penulis']) ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <time datetime="<?= esc($berita['tanggal'] ?? '') ?>">
                            <?= !empty($berita['tanggal']) ? date('d F Y', strtotime($berita['tanggal'])) : '' ?>
                        </time>
                    </div>

                    <?php if (isset($berita['views'])) : ?>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <span><?= number_format((int)$berita['views']) ?>x dibaca</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Gambar Utama -->
            <?php if ($gambarUtama !== '') : ?>
                <div class="rounded-2xl overflow-hidden bg-emerald-950 border border-slate-200/60 max-h-[460px] w-full">
                    <img
                        src="<?= esc($gambarUtama) ?>"
                        alt="<?= esc($berita['judul'] ?? '') ?>"
                        class="w-full h-full object-cover"
                        onerror="this.onerror=null; this.src='https://placehold.co/1200x630/022c22/f59e0b?text=Berita+STAI+DDI+Majene';">
                </div>
            <?php endif; ?>

            <!-- Isi Berita -->
            <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed text-sm sm:text-base space-y-4 text-justify">
                <?php
                $isiBerita = $berita['isi'] ?? '';
                echo ($isiBerita !== strip_tags($isiBerita)) ? $isiBerita : nl2br(esc($isiBerita));
                ?>
            </div>

            <!-- Footer Artikel: Bagikan & Kembali -->
            <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <a href="<?= base_url('berita') ?>" class="inline-flex items-center text-xs font-extrabold text-emerald-700 hover:text-amber-600 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Daftar Berita
                </a>

                <!-- Tombol Bagikan Sosial Media dengan Ikon -->
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold text-slate-400 mr-1">Bagikan:</span>

                    <!-- WhatsApp -->
                    <a href="https://api.whatsapp.com/send?text=<?= urlencode(($berita['judul'] ?? '') . ' - ' . current_url()) ?>"
                        target="_blank" rel="noopener noreferrer" title="Bagikan ke WhatsApp"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white text-xs font-bold transition">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964.984-3.595c-.607-1.052-.927-2.246-.926-3.468.001-3.825 3.113-6.937 6.937-6.937 1.856.001 3.598.723 4.907 2.034 1.31 1.311 2.031 3.054 2.03 4.908-.001 3.825-3.113 6.938-6.937 6.938z" />
                        </svg>
                        <span>WhatsApp</span>
                    </a>

                    <!-- Facebook -->
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(current_url()) ?>"
                        target="_blank" rel="noopener noreferrer" title="Bagikan ke Facebook"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-700 text-blue-700 hover:text-white text-xs font-bold transition">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z" />
                        </svg>
                        <span>Facebook</span>
                    </a>

                    <!-- X / Twitter -->
                    <a href="https://twitter.com/intent/tweet?text=<?= urlencode($berita['judul'] ?? '') ?>&url=<?= urlencode(current_url()) ?>"
                        target="_blank" rel="noopener noreferrer" title="Bagikan ke X (Twitter)"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-700 text-white text-xs font-bold transition">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                        </svg>
                        <span>X</span>
                    </a>

                    <!-- Telegram -->
                    <a href="https://t.me/share/url?url=<?= urlencode(current_url()) ?>&text=<?= urlencode($berita['judul'] ?? '') ?>"
                        target="_blank" rel="noopener noreferrer" title="Bagikan ke Telegram"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-600 text-sky-700 hover:text-white text-xs font-bold transition">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                        </svg>
                        <span>Telegram</span>
                    </a>

                    <!-- Salin Link -->
                    <button type="button"
                        @click="navigator.clipboard.writeText('<?= current_url() ?>'); copied = true; setTimeout(() => copied = false, 2000)"
                        title="Salin Tautan"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-amber-500 text-slate-700 hover:text-emerald-950 text-xs font-bold transition">
                        <svg x-show="!copied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                        </svg>
                        <svg x-show="copied" x-cloak class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                        <span x-text="copied ? 'Tersalin!' : 'Salin Link'"></span>
                    </button>
                </div>
            </div>
        </article>

        <!-- ================= SIDEBAR BERITA TERKINI ================= -->
        <aside class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm space-y-4">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-3.5">
                    <span class="w-2 h-5 rounded-full bg-amber-500"></span>
                    <h3 class="text-base font-extrabold text-slate-800">
                        Berita Terkini
                    </h3>
                </div>

                <?php if (!empty($beritaTerkini) && is_array($beritaTerkini)) : ?>
                    <div class="space-y-4 divide-y divide-slate-100">
                        <?php foreach ($beritaTerkini as $item) : ?>
                            <?php
                            $slugOrId = !empty($item['slug']) ? $item['slug'] : ($item['id_berita'] ?? $item['id'] ?? '');
                            $urlItem  = base_url('berita/detail/' . $slugOrId);
                            $imgItem  = $resolveImgBerita($item['gambar'] ?? '');
                            ?>
                            <div class="pt-3.5 first:pt-0 flex items-start gap-3 group">
                                <a href="<?= $urlItem ?>" class="w-16 h-16 rounded-xl overflow-hidden bg-emerald-950 shrink-0 border border-slate-200/60">
                                    <?php if ($imgItem !== '') : ?>
                                        <img src="<?= esc($imgItem) ?>"
                                            alt="<?= esc($item['judul'] ?? '') ?>"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                            onerror="this.onerror=null; this.src='https://placehold.co/200x200/022c22/f59e0b?text=STAI';">
                                    <?php else : ?>
                                        <div class="w-full h-full flex items-center justify-center text-[10px] font-bold text-amber-400">
                                            STAI
                                        </div>
                                    <?php endif; ?>
                                </a>

                                <div class="min-w-0 flex-1 space-y-1">
                                    <time class="block text-[11px] font-semibold text-amber-600">
                                        <?= !empty($item['tanggal']) ? date('d M Y', strtotime($item['tanggal'])) : '' ?>
                                    </time>
                                    <h4 class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-emerald-700 transition line-clamp-2 leading-snug">
                                        <a href="<?= $urlItem ?>">
                                            <?= esc($item['judul'] ?? '') ?>
                                        </a>
                                    </h4>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else : ?>
                    <p class="text-xs text-slate-500">Belum ada berita lainnya.</p>
                <?php endif; ?>
            </div>

            <!-- Kartu Info PMB Singkat di Sidebar -->
            <div class="bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-950 rounded-3xl p-6 text-white shadow-lg border border-emerald-800/60 space-y-3">
                <span class="inline-block px-2.5 py-1 rounded-lg bg-amber-500/20 border border-amber-400/30 text-amber-300 text-[10px] font-bold uppercase tracking-wider">
                    PMB Online
                </span>
                <h3 class="text-base font-extrabold leading-snug">
                    Penerimaan Mahasiswa Baru <?= esc($namaKampus) ?>
                </h3>
                <p class="text-xs text-emerald-100/85 leading-relaxed">
                    Daftarkan diri Anda secara online untuk bergabung bersama pilihan program studi unggulan kami.
                </p>
                <a href="<?= base_url('pmb') ?>" class="block w-full text-center py-2.5 px-4 bg-amber-500 hover:bg-amber-400 text-emerald-950 font-extrabold text-xs rounded-xl shadow transition">
                    Daftar Sekarang &rarr;
                </a>
            </div>
        </aside>

    </div>
</div>

<?= $this->endSection() ?>