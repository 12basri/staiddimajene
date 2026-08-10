<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Breadcrumb & Header -->
<div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between">
    <div>
        <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
            <a href="<?= base_url('admin/profil/tentang-kami') ?>" class="hover:text-slate-600">Tentang Kami</a>
            <span>/</span>
            <span class="text-slate-600 font-medium">Edit Informasi</span>
        </div>
        <h2 class="text-2xl font-bold text-slate-800">Edit Profil Tentang Kami</h2>
    </div>
</div>

<!-- Form Card -->
<div class="bg-white rounded-2xl p-6 md:p-8 border border-slate-200/80 shadow-sm max-w-4xl">
    <form action="<?= base_url('admin/profil/tentang-kami/update') ?>" method="POST" class="space-y-6">
        <?= csrf_field() ?>

        <!-- Gambaran Umum / Deskripsi -->
        <div>
            <label for="deskripsi" class="block text-sm font-semibold text-slate-700 mb-2">Gambaran Umum / Profil</label>
            <textarea id="deskripsi" name="deskripsi" rows="5"
                class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:outline-none focus:border-pwm-emerald focus:ring-1 focus:ring-pwm-emerald transition resize-none"
                placeholder="Tuliskan gambaran umum PWM Sulbar...">Pimpinan Wilayah Muhammadiyah (PWM) Sulawesi Barat merupakan tingkatan persyarikatan Muhammadiyah di tingkat provinsi Sulawesi Barat yang mengoordinasikan Pimpinan Daerah Muhammadiyah (PDM) di seluruh kabupaten se-Sulawesi Barat.</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Alamat Kantor -->
            <div>
                <label for="alamat" class="block text-sm font-semibold text-slate-700 mb-2">Alamat Kantor</label>
                <textarea id="alamat" name="alamat" rows="3"
                    class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:outline-none focus:border-pwm-emerald focus:ring-1 focus:ring-pwm-emerald transition resize-none"
                    placeholder="Masukkan alamat lengkap kantor...">Jl. Soekarno Hatta No. 123, Mamuju, Sulawesi Barat, Kode Pos 91511.</textarea>
            </div>

            <!-- Kontak (Email & Telepon) -->
            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email Resmi</label>
                    <input type="email" id="email" name="email" value="info@pwmsulbar.or.id"
                        class="w-full px-4 py-2.5 text-sm rounded-xl border border-slate-200 focus:outline-none focus:border-pwm-emerald focus:ring-1 focus:ring-pwm-emerald transition"
                        placeholder="contoh@pwmsulbar.or.id">
                </div>
                <div>
                    <label for="telepon" class="block text-sm font-semibold text-slate-700 mb-2">Nomor Telepon / Fax</label>
                    <input type="text" id="telepon" name="telepon" value="(0426) 123456"
                        class="w-full px-4 py-2.5 text-sm rounded-xl border border-slate-200 focus:outline-none focus:border-pwm-emerald focus:ring-1 focus:ring-pwm-emerald transition"
                        placeholder="(0426) xxxxxx">
                </div>
            </div>
        </div>

        <hr class="border-slate-100 my-6">

        <!-- Action Buttons -->
        <div class="flex items-center justify-end space-x-3">
            <a href="<?= base_url('admin/profil/tentang-kami') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-medium text-sm rounded-xl transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 bg-pwm-emerald hover:bg-emerald-700 text-white font-medium text-sm rounded-xl shadow-md transition flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>