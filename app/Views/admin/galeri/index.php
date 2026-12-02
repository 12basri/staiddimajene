<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
if (!function_exists('getAdminVideoEmbedUrl')) {
    function getAdminVideoEmbedUrl(?string $input): string
    {
        $raw = trim((string) $input);
        if ($raw === '') {
            return '';
        }

        if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $raw, $mIframe)) {
            $raw = trim($mIframe[1]);
        }

        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?|shorts|live)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $raw, $mYt)) {
            return 'https://www.youtube.com/embed/' . $mYt[1] . '?rel=0';
        }

        if (preg_match('~drive\.google\.com/(?:file/d/|open\?id=)([a-zA-Z0-9_-]+)~i', $raw, $mDrive)) {
            return 'https://drive.google.com/file/d/' . $mDrive[1] . '/preview';
        }

        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~i', $raw, $mVimeo)) {
            return 'https://player.vimeo.com/video/' . $mVimeo[1];
        }

        return $raw;
    }
}
?>

<div x-data="{
    modalTambah: false,
    modalEdit: false,
    tipeTambah: 'Foto',
    urlTambah: '',
    editData: {},
    parseEmbedUrl(input) {
        if (!input) return '';
        let raw = input.trim();
        const iframeMatch = raw.match(/<iframe[^>]+src=[&quot;']([^&quot;']+)[&quot;']/i);
        if (iframeMatch) raw = iframeMatch[1].trim();

        const ytMatch = raw.match(/(?:youtube(?:-nocookie)?\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts|live)\/|.*[?&]v=)|youtu\.be\/)([^&quot;&?\/ ]{11})/i);
        if (ytMatch) return 'https://www.youtube.com/embed/' + ytMatch[1] + '?rel=0';

        const driveMatch = raw.match(/drive\.google\.com\/(?:file\/d\/|open\?id=)([a-zA-Z0-9_-]+)/i);
        if (driveMatch) return 'https://drive.google.com/file/d/' + driveMatch[1] + '/preview';

        const vimeoMatch = raw.match(/vimeo\.com\/(?:video\/)?(\d+)/i);
        if (vimeoMatch) return 'https://player.vimeo.com/video/' + vimeoMatch[1];

        return raw;
    },
    bukaEdit(row) {
        this.editData = {
            id_galeri: row.id_galeri,
            judul: row.judul || '',
            tipe: row.tipe || 'Foto',
            file_atau_url: row.file_atau_url || '',
            keterangan: row.keterangan || '',
            tanggal: row.tanggal || ''
        };
        this.modalEdit = true;
    }
}">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Galeri Foto &amp; Video</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola dokumentasi kegiatan, prestasi siswa, dan video profil SMK YPPP Wonomulyo.</p>
        </div>
        <button @click="tipeTambah = 'Foto'; urlTambah = ''; modalTambah = true" class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
            + Tambah Galeri
        </button>
    </div>

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-medium">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- Tabel Daftar Galeri -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4">No</th>
                        <th class="py-3.5 px-4">Media</th>
                        <th class="py-3.5 px-4">Judul &amp; Keterangan</th>
                        <th class="py-3.5 px-4">Tipe</th>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php if (!empty($galeriList)) : ?>
                        <?php $no = 1;
                        foreach ($galeriList as $row) : ?>
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 text-slate-500 text-xs"><?= $no++ ?></td>
                                <td class="py-3 px-4">
                                    <?php if (($row['tipe'] ?? 'Foto') === 'Foto' && !empty($row['file_atau_url'])) : ?>
                                        <div class="w-24 h-14 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden">
                                            <img src="<?= base_url('uploads/galeri/' . $row['file_atau_url']) ?>" alt="<?= esc($row['judul']) ?>" class="w-full h-full object-cover">
                                        </div>
                                    <?php else : ?>
                                        <?php $embedPreview = getAdminVideoEmbedUrl($row['file_atau_url'] ?? ''); ?>
                                        <?php if (!empty($embedPreview)) : ?>
                                            <div class="w-32 aspect-video rounded-lg bg-black border border-slate-200 overflow-hidden">
                                                <iframe src="<?= esc($embedPreview) ?>" class="w-full h-full border-0" loading="lazy" allowfullscreen></iframe>
                                            </div>
                                        <?php else : ?>
                                            <span class="text-xs text-slate-400">-</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4 max-w-md">
                                    <p class="font-bold text-slate-800"><?= esc($row['judul'] ?? '-') ?></p>
                                    <p class="text-xs text-slate-400 line-clamp-1"><?= esc($row['keterangan'] ?: '-') ?></p>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= ($row['tipe'] ?? 'Foto') === 'Foto' ? 'bg-blue-50 text-blue-700' : 'bg-rose-50 text-rose-700' ?>">
                                        <?= esc($row['tipe'] ?? 'Foto') ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-xs font-semibold text-slate-600 whitespace-nowrap">
                                    <?= !empty($row['tanggal']) ? esc(date('d M Y', strtotime($row['tanggal']))) : '-' ?>
                                </td>
                                <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                    <button @click='bukaEdit(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8') ?>)' class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold transition">
                                        Edit
                                    </button>
                                    <a href="<?= base_url('admin/galeri/hapus/' . $row['id_galeri']) ?>" onclick="return confirm('Yakin ingin menghapus item galeri ini?')" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="py-8 text-center text-xs text-slate-400">Belum ada data foto atau video galeri.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH GALERI -->
    <div x-show="modalTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalTambah = false" class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-base font-bold text-slate-800">Tambah Dokumentasi Galeri</h3>
                <button @click="modalTambah = false" class="text-slate-400 hover:text-slate-600 font-bold text-lg">&times;</button>
            </div>
            <form action="<?= base_url('admin/galeri/simpan') ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Dokumentasi *</label>
                    <input type="text" name="judul" required placeholder="Contoh: Praktik Kerja Lapangan Jurusan TKJ" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tipe Media</label>
                        <select name="tipe" x-model="tipeTambah" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Foto">Foto</option>
                            <option value="Video">Video (URL Embed / YouTube)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Kegiatan</label>
                        <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                </div>
                <div x-show="tipeTambah === 'Foto'">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Upload File Foto *</label>
                    <input type="file" name="file_foto" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
                <div x-show="tipeTambah === 'Video'" class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">URL Video (YouTube / Google Drive / Embed) *</label>
                    <input type="text" name="url_video" x-model="urlTambah" placeholder="https://www.youtube.com/watch?v=... atau https://youtu.be/..." class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    <template x-if="parseEmbedUrl(urlTambah)">
                        <div class="aspect-video w-full rounded-xl overflow-hidden bg-black border border-slate-200 mt-2">
                            <iframe :src="parseEmbedUrl(urlTambah)" class="w-full h-full border-0" allowfullscreen></iframe>
                        </div>
                    </template>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan (Opsional)</label>
                    <textarea name="keterangan" rows="3" placeholder="Deskripsi singkat mengenai foto atau video..." class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
                </div>
                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalTambah = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Simpan Galeri</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT GALERI -->
    <div x-show="modalEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div @click.away="modalEdit = false" class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-base font-bold text-slate-800">Edit Dokumentasi Galeri</h3>
                <button @click="modalEdit = false" class="text-slate-400 hover:text-slate-600 font-bold text-lg">&times;</button>
            </div>
            <form :action="'<?= base_url('admin/galeri/update/') ?>' + editData.id_galeri" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Dokumentasi *</label>
                    <input type="text" name="judul" x-model="editData.judul" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tipe Media</label>
                        <select name="tipe" x-model="editData.tipe" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Foto">Foto</option>
                            <option value="Video">Video (URL Embed / YouTube)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Kegiatan</label>
                        <input type="date" name="tanggal" x-model="editData.tanggal" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                </div>
                <div x-show="editData.tipe === 'Foto'">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti File Foto (Opsional)</label>
                    <input type="file" name="file_foto" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
                <div x-show="editData.tipe === 'Video'" class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">URL Video (YouTube / Google Drive / Embed) *</label>
                    <input type="text" name="url_video" x-model="editData.file_atau_url" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    <template x-if="parseEmbedUrl(editData.file_atau_url)">
                        <div class="aspect-video w-full rounded-xl overflow-hidden bg-black border border-slate-200 mt-2">
                            <iframe :src="parseEmbedUrl(editData.file_atau_url)" class="w-full h-full border-0" allowfullscreen></iframe>
                        </div>
                    </template>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan (Opsional)</label>
                    <textarea name="keterangan" x-model="editData.keterangan" rows="3" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
                </div>
                <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="modalEdit = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">Update Galeri</button>
                </div>
            </form>
        </div>
    </div>

</div>

<?= $this->endSection() ?>