<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header Halaman -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Visi, Misi &amp; Tujuan Kampus</h2>
        <p class="text-xs text-slate-500 mt-1">Kelola pernyataan visi, misi, dan tujuan pendidikan tinggi STAI DDI Majene.</p>
    </div>
</div>

<!-- Flash Message Sukses -->
<?php if (session()->getFlashdata('success')) : ?>
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium flex items-center justify-between">
        <span><?= session()->getFlashdata('success') ?></span>
    </div>
<?php endif; ?>

<!-- Form Update Visi, Misi & Tujuan -->
<form action="<?= base_url('admin/profil/visi-misi/update') ?>" method="POST" class="space-y-6">
    <?= csrf_field() ?>

    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
        <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-3">Formulir Visi, Misi &amp; Tujuan</h3>

        <!-- Input Visi -->
        <div>
            <label for="visi" class="block text-xs font-bold text-slate-700 mb-1.5">Visi Kampus</label>
            <textarea name="visi" id="visi" rows="3" required placeholder="Tuliskan visi STAI DDI Majene..."
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"><?= esc($visi_misi['visi'] ?? '') ?></textarea>
        </div>

        <!-- Input Misi -->
        <div>
            <label for="misi" class="block text-xs font-bold text-slate-700 mb-1.5">Misi Kampus</label>
            <textarea name="misi" id="misi" rows="6" required placeholder="Tuliskan poin-poin misi STAI DDI Majene..."
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"><?= esc($visi_misi['misi'] ?? '') ?></textarea>
            <p class="text-[11px] text-slate-400 mt-1">Gunakan baris baru (Enter) untuk memisahkan setiap poin misi.</p>
        </div>

        <!-- Input Tujuan -->
        <div>
            <label for="tujuan" class="block text-xs font-bold text-slate-700 mb-1.5">Tujuan Kampus</label>
            <textarea name="tujuan" id="tujuan" rows="6" placeholder="Tuliskan tujuan pendidikan tinggi STAI DDI Majene..."
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none"><?= esc($visi_misi['tujuan'] ?? '') ?></textarea>
            <p class="text-[11px] text-slate-400 mt-1">Gunakan baris baru (Enter) untuk memisahkan setiap poin tujuan.</p>
        </div>

        <!-- Tombol Simpan -->
        <div class="pt-2 flex justify-end">
            <button type="submit" class="px-6 py-3 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
                Simpan Visi, Misi &amp; Tujuan
            </button>
        </div>
    </div>
</form>

<?= $this->endSection() ?>