<?= $this->extend('pages/layout/main') ?>

<!-- Meta Tags untuk Share Sosial Media (WhatsApp, FB, Twitter/X) -->
<?= $this->section('head') ?>
<?php
$shareImg = !empty($berita['gambar'])
    ? base_url('uploads/berita/' . $berita['gambar'])
    : base_url('assets/images/default-share.jpg');

$shareDesc = character_limiter(strip_tags($berita['isi'] ?? ''), 150);
?>
<!-- Open Graph Basic -->
<meta property="og:type" content="article" />
<meta property="og:site_name" content="SMK YPPP Wonomulyo" />
<meta property="og:title" content="<?= esc($berita['judul']) ?>" />
<meta property="og:description" content="<?= esc($shareDesc) ?>" />

<!-- Open Graph Image -->
<meta property="og:image" content="<?= $shareImg ?>" />
<meta property="og:image:secure_url" content="<?= $shareImg ?>" />
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:width" content="1200" />
<meta property="og:image:height" content="630" />
<meta property="og:url" content="<?= current_url() ?>" />

<!-- Twitter / X Card -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="<?= esc($berita['judul']) ?>" />
<meta name="twitter:description" content="<?= esc($shareDesc) ?>" />
<meta name="twitter:image" content="<?= $shareImg ?>" />
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div x-data="{ copied: false }" class="max-w-7xl mx-auto px-4 py-6 mb-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- ================= KONTEN UTAMA BERITA ================= -->
        <article class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 lg:p-10 shadow-sm space-y-6">

            <!-- Breadcrumb -->
            <nav aria-label="Breadcrumb" class="text-xs font-semibold text-slate-500 flex flex-wrap items-center gap-2">
                <a href="<?= base_url('/') ?>" class="hover:text-blue-700 transition">Beranda</a>
                <span>/</span>
                <a href="<?= base_url('berita') ?>" class="hover:text-blue-700 transition">Berita</a>
                <span>/</span>
                <span class="text-slate-800 font-bold line-clamp-1"><?= esc($berita['judul']) ?></span>
            </nav>

            <!-- Kategori, Judul & Meta Data -->
            <div class="space-y-3.5 border-b border-slate-100 pb-6">
                <?php if (!empty($berita['kategori'])) : ?>
                    <span class="inline-block px-3 py-1 rounded-lg bg-blue-50 border border-blue-200/70 text-blue-700 text-[11px] font-bold uppercase tracking-wider">
                        <?= esc($berita['kategori']) ?>
                    </span>
                <?php endif; ?>

                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-tight">
                    <?= esc($berita['judul']) ?>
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
                        <svg class="w-4 h-4 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            <?php if (!empty($berita['gambar'])) : ?>
                <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200/60 max-h-[460px] w-full">
                    <img
                        src="<?= base_url('uploads/berita/' . $berita['gambar']) ?>"
                        alt="<?= esc($berita['judul']) ?>"
                        class="w-full h-full object-cover"
                        onerror="this.onerror=null; this.src='https://placehold.co/1200x630/0f172a/f59e0b?text=Berita+SMK+YPPP+Wonomulyo';">
                </div>
            <?php endif; ?>

            <!-- Isi Berita -->
            <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed text-sm sm:text-base space-y-4 text-justify">
                <?php
                $isiBerita = $berita['isi'] ?? '';
                // Tampilkan HTML jika disimpan melalui rich text editor, atau nl2br jika teks biasa
                echo ($isiBerita !== strip_tags($isiBerita)) ? $isiBerita : nl2br(esc($isiBerita));
                ?>
            </div>

            <!-- Footer Artikel: Bagikan & Kembali -->
            <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <a href="<?= base_url('berita') ?>" class="inline-flex items-center text-xs font-extrabold text-blue-700 hover:text-amber-600 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Daftar Berita
                </a>

                <!-- Tombol Bagikan -->
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold text-slate-400 mr-1">Bagikan:</span>
                    <a href="https://api.whatsapp.com/send?text=<?= urlencode($berita['judul'] . ' - ' . current_url()) ?>"
                        target="_blank" rel="noopener noreferrer"
                        class="px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white text-xs font-bold transition">
                        WhatsApp
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(current_url()) ?>"
                        target="_blank" rel="noopener noreferrer"
                        class="px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-700 text-blue-700 hover:text-white text-xs font-bold transition">
                        Facebook
                    </a>
                    <button type="button"
                        @click="navigator.clipboard.writeText('<?= current_url() ?>'); copied = true; setTimeout(() => copied = false, 2000)"
                        class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-amber-500 text-slate-700 hover:text-slate-950 text-xs font-bold transition">
                        <span x-text="copied ? 'Tautan Disalin!' : 'Salin Link'"></span>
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
                            $slugOrId  = !empty($item['slug']) ? $item['slug'] : ($item['id_berita'] ?? '');
                            $urlItem   = base_url('berita/detail/' . $slugOrId);
                            ?>
                            <div class="pt-3.5 first:pt-0 flex items-start gap-3 group">
                                <a href="<?= $urlItem ?>" class="w-16 h-16 rounded-xl overflow-hidden bg-slate-900 shrink-0 border border-slate-200/60">
                                    <?php if (!empty($item['gambar'])) : ?>
                                        <img src="<?= base_url('uploads/berita/' . $item['gambar']) ?>"
                                            alt="<?= esc($item['judul']) ?>"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                            onerror="this.onerror=null; this.src='https://placehold.co/200x200/0f172a/f59e0b?text=SMK';">
                                    <?php else : ?>
                                        <div class="w-full h-full flex items-center justify-center text-[10px] font-bold text-amber-400">
                                            SMK
                                        </div>
                                    <?php endif; ?>
                                </a>

                                <div class="min-w-0 flex-1 space-y-1">
                                    <time class="block text-[11px] font-semibold text-amber-600">
                                        <?= !empty($item['tanggal']) ? date('d M Y', strtotime($item['tanggal'])) : '' ?>
                                    </time>
                                    <h4 class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-blue-700 transition line-clamp-2 leading-snug">
                                        <a href="<?= $urlItem ?>">
                                            <?= esc($item['judul']) ?>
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

            <!-- Kartu Info PPDB Singkat di Sidebar -->
            <div class="bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950 rounded-3xl p-6 text-white shadow-lg border border-blue-900/50 space-y-3">
                <span class="inline-block px-2.5 py-1 rounded-lg bg-amber-500/20 border border-amber-400/30 text-amber-300 text-[10px] font-bold uppercase tracking-wider">
                    PPDB Online
                </span>
                <h3 class="text-base font-extrabold leading-snug">
                    Penerimaan Peserta Didik Baru SMK YPPP Wonomulyo
                </h3>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Daftarkan diri Anda secara online untuk bergabung bersama pilihan kompetensi keahlian unggulan kami.
                </p>
                <a href="<?= base_url('ppdb') ?>" class="block w-full text-center py-2.5 px-4 bg-amber-500 hover:bg-amber-400 text-slate-950 font-extrabold text-xs rounded-xl shadow transition">
                    Daftar Sekarang &rarr;
                </a>
            </div>
        </aside>

    </div>
</div>

<?= $this->endSection() ?>