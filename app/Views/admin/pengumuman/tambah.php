<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Buat Pengumuman Baru</h2>
        <p class="text-xs text-slate-500 mt-1">Publikasikan pengumuman atau surat edaran resmi STAI DDI Majene.</p>
    </div>
    <a href="<?= base_url('admin/pengumuman') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        &larr; Kembali
    </a>
</div>

<form id="formPengumuman" action="<?= base_url('admin/pengumuman/simpan') ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Pengumuman / Edaran <span class="text-red-500">*</span></label>
        <input type="text" name="judul" required placeholder="Contoh: Jadwal Pengisian KRS Semester Genap"
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Unit / Penulis</label>
            <input type="text" name="penulis" value="Bagian Akademik"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal</label>
            <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>"
                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Status</label>
            <select name="status" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:border-emerald-600 focus:outline-none">
                <option value="Publish" selected>Publish</option>
                <option value="Draft">Draft</option>
            </select>
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">File Lampiran (PDF / Gambar Surat Edaran)</label>
        <input type="file" name="file_lampiran" accept=".pdf,image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Isi Pengumuman <span class="text-red-500">*</span></label>
        <textarea name="isi" id="editorPengumuman" rows="8" placeholder="Tuliskan rincian pengumuman..."></textarea>
    </div>

    <div class="pt-3 border-t border-slate-100 flex justify-end space-x-3">
        <a href="<?= base_url('admin/pengumuman') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md transition">
            Terbitkan Pengumuman
        </button>
    </div>
</form>

<!-- Styling & Script CKEditor 5 Classic -->
<style>
    .ck-editor__editable_inline {
        min-height: 280px;
        font-size: 0.9rem;
        line-height: 1.7;
        border-bottom-left-radius: 0.75rem !important;
        border-bottom-right-radius: 0.75rem !important;
    }

    .ck-toolbar {
        border-top-left-radius: 0.75rem !important;
        border-top-right-radius: 0.75rem !important;
        background-color: #f8fafc !important;
    }

    .ck.ck-editor__editable.ck-focused:not(.ck-editor__nested-editable) {
        border-color: #059669 !important;
        box-shadow: 0 0 0 1px #059669 !important;
    }
</style>
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    let editorInstance;
    ClassicEditor
        .create(document.querySelector('#editorPengumuman'), {
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|',
                'insertTable', 'undo', 'redo'
            ],
            placeholder: 'Tuliskan rincian pengumuman atau edaran resmi di sini...'
        })
        .then(editor => {
            editorInstance = editor;
        })
        .catch(error => {
            console.error(error);
        });

    document.getElementById('formPengumuman').addEventListener('submit', function(e) {
        if (editorInstance) {
            const isiData = editorInstance.getData().trim();
            if (!isiData) {
                e.preventDefault();
                alert('Isi pengumuman tidak boleh kosong.');
                return false;
            }
            document.querySelector('#editorPengumuman').value = isiData;
        }
    });
</script>

<?= $this->endSection() ?>