<?php

namespace App\Controllers;

use App\Models\BannerModel;
use App\Models\BeritaModel;
use App\Models\DokumenArsipModel;
use App\Models\DosenTendikModel;
use App\Models\FasilitasModel;
use App\Models\GaleriModel;
use App\Models\LembagaUnitModel;
use App\Models\MitraKerjasamaModel;
use App\Models\PengumumanModel;
use App\Models\PmbPendaftarModel;
use App\Models\PrestasiModel;
use App\Models\ProfilKampusModel;
use App\Models\ProgramStudiModel;
use App\Models\SliderModel;
use App\Models\StrukturPejabatModel;
use App\Models\UkmOrganisasiModel;
use App\Models\VisiMisiModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    protected ProfilKampusModel $profilModel;
    protected VisiMisiModel $visiMisiModel;
    protected StrukturPejabatModel $pejabatModel;
    protected ProgramStudiModel $prodiModel;
    protected DosenTendikModel $dosenModel;
    protected LembagaUnitModel $lembagaModel;
    protected UkmOrganisasiModel $ukmModel;
    protected FasilitasModel $fasilitasModel;
    protected PrestasiModel $prestasiModel;
    protected MitraKerjasamaModel $mitraModel;
    protected PmbPendaftarModel $pmbModel;
    protected BeritaModel $beritaModel;
    protected PengumumanModel $pengumumanModel;
    protected DokumenArsipModel $dokumenModel;
    protected GaleriModel $galeriModel;
    protected SliderModel $sliderModel;
    protected BannerModel $bannerModel;

    public function __construct()
    {
        helper(['text', 'url', 'number', 'form']);

        $this->profilModel     = new ProfilKampusModel();
        $this->visiMisiModel   = new VisiMisiModel();
        $this->pejabatModel    = new StrukturPejabatModel();
        $this->prodiModel      = new ProgramStudiModel();
        $this->dosenModel      = new DosenTendikModel();
        $this->lembagaModel    = new LembagaUnitModel();
        $this->ukmModel        = new UkmOrganisasiModel();
        $this->fasilitasModel  = new FasilitasModel();
        $this->prestasiModel   = new PrestasiModel();
        $this->mitraModel      = new MitraKerjasamaModel();
        $this->pmbModel        = new PmbPendaftarModel();
        $this->beritaModel     = new BeritaModel();
        $this->pengumumanModel = new PengumumanModel();
        $this->dokumenModel    = new DokumenArsipModel();
        $this->galeriModel     = new GaleriModel();
        $this->sliderModel     = new SliderModel();
        $this->bannerModel     = new BannerModel();
    }

    /**
     * Data global untuk Navbar & Footer (Identitas Kampus & Daftar Prodi)
     */
    private function getNavData(): array
    {
        $profilKampus = $this->profilModel->first() ?? [];
        $navProdi     = $this->prodiModel
            ->where('status', 'Aktif')
            ->orderBy('nama_prodi', 'ASC')
            ->findAll();

        return [
            'profilKampus'  => $profilKampus,
            'profilSekolah' => $profilKampus,
            'identitas'     => $profilKampus,
            'navProdi'      => $navProdi,
            'navJurusan'    => $navProdi,
        ];
    }

    // ==========================================
    // 1. HALAMAN BERANDA
    // ==========================================

    public function index(): string
    {
        $db           = \Config\Database::connect();
        $tabelDosen   = $this->dosenModel->table ?? 'dosen_tendik';
        $tabelSlider  = $this->sliderModel->table ?? 'slider';
        $tabelPejabat = $this->pejabatModel->table ?? 'struktur_pejabat';

        $prodiAktif = $this->prodiModel->where('status', 'Aktif')->orderBy('id_prodi', 'ASC')->findAll();
        $mitraAktif = $this->mitraModel->orderBy('id_mitra', 'DESC')->findAll();

        $totalDosen = $db->fieldExists('status', $tabelDosen)
            ? $this->dosenModel->where('status', 'Aktif')->countAllResults()
            : $this->dosenModel->countAllResults();

        // Query Sliders (aman jika kolom 'urutan' tidak tersedia)
        $sliderOrder = $db->fieldExists('urutan', $tabelSlider) ? 'urutan' : ($this->sliderModel->primaryKey ?? 'id');
        $sliders     = $this->sliderModel->where('status', 'aktif')->orderBy($sliderOrder, 'ASC')->findAll();

        // Query Pejabat (aman jika kolom 'urutan' tidak tersedia)
        $pejabatOrder = $db->fieldExists('urutan', $tabelPejabat) ? 'urutan' : ($this->pejabatModel->primaryKey ?? 'id_pejabat');
        $pejabat      = $this->pejabatModel->where('status', 'Aktif')->orderBy($pejabatOrder, 'ASC')->findAll();

        $data = array_merge($this->getNavData(), [
            'title'          => 'STAI DDI Majene - Berilmu Amaliah, Beramal Ilmiah & Berakhlakul Karimah',
            'sliders'        => $sliders,
            'banners'        => $this->bannerModel->where('status', 'aktif')->orderBy('id', 'DESC')->findAll(),
            'prodi'          => $prodiAktif,
            'prodi_list'     => $prodiAktif,
            'pejabat'        => $pejabat,
            'berita'         => $this->beritaModel->where('status', 'Publish')->orderBy('tanggal', 'DESC')->findAll(6),
            'pengumuman'     => $this->pengumumanModel->where('status', 'Publish')->orderBy('tanggal', 'DESC')->findAll(4),
            'prestasi'       => $this->prestasiModel->orderBy('tahun', 'DESC')->orderBy('id_prestasi', 'DESC')->findAll(4),
            'mitra'          => $mitraAktif,
            'mitra_list'     => $mitraAktif,
            'galeri'         => $this->galeriModel->orderBy('tanggal', 'DESC')->findAll(6),

            // Statistik Realtime Kampus
            'total_prodi'    => $this->prodiModel->where('status', 'Aktif')->countAllResults(),
            'total_dosen'    => $totalDosen,
            'total_ukm'      => $this->ukmModel->where('status', 'Aktif')->countAllResults(),
            'total_mitra'    => $this->mitraModel->countAllResults(),
            'total_prestasi' => $this->prestasiModel->countAllResults(),
        ]);

        $viewPath = is_file(APPPATH . 'Views/pages/beranda.php')
            ? 'pages/beranda'
            : 'pages/home';

        return view($viewPath, $data);
    }

    // ==========================================
    // 2. PROFIL KAMPUS
    // ==========================================

    public function profil(): string
    {
        $db          = \Config\Database::connect();
        $tabelSlider = $this->sliderModel->table ?? 'slider';
        $sliderOrder = $db->fieldExists('urutan', $tabelSlider) ? 'urutan' : ($this->sliderModel->primaryKey ?? 'id');

        $profil  = $this->profilModel->first() ?? [];
        $sliders = $this->sliderModel->where('status', 'aktif')->orderBy($sliderOrder, 'ASC')->findAll();

        $data = array_merge($this->getNavData(), [
            'title'     => 'Profil & Gambaran Umum - STAI DDI Majene',
            'profil'    => $profil,
            'identitas' => $profil,
            'banners'   => $sliders,
        ]);

        $viewPath = is_file(APPPATH . 'Views/pages/profil/index.php')
            ? 'pages/profil/index'
            : 'pages/profil/tentang_kami';

        return view($viewPath, $data);
    }

    public function visiMisi(): string
    {
        $data = array_merge($this->getNavData(), [
            'title'     => 'Visi, Misi & Tujuan - STAI DDI Majene',
            'visi_misi' => $this->visiMisiModel->orderBy('id_visi', 'DESC')->first() ?? [],
        ]);

        return view('pages/profil/visi_misi', $data);
    }

    public function strukturPejabat(): string
    {
        $db           = \Config\Database::connect();
        $tabelPejabat = $this->pejabatModel->table ?? 'struktur_pejabat';
        $builder      = $this->pejabatModel->where('status', 'Aktif');

        if ($db->fieldExists('urutan', $tabelPejabat)) {
            $builder->orderBy('urutan', 'ASC');
        }

        $pejabatList = $builder->orderBy('id_pejabat', 'ASC')->findAll();

        $data = array_merge($this->getNavData(), [
            'title'        => 'Struktur Pejabat Kampus - STAI DDI Majene',
            'pejabatList'  => $pejabatList,
            'pejabat_list' => $pejabatList,
            'pejabat'      => $pejabatList,
        ]);

        $viewPath = is_file(APPPATH . 'Views/pages/profil/pejabat.php')
            ? 'pages/profil/pejabat'
            : 'pages/profil/struktur_pejabat';

        return view($viewPath, $data);
    }

    public function dosen(): string
    {
        $db         = \Config\Database::connect();
        $tabelDosen = $this->dosenModel->table ?? 'dosen_tendik';
        $kategori   = $this->request->getGet('kategori');

        // Deteksi otomatis nama kolom yang ada pada tabel Dosen & Tendik
        $kolomStatus   = $db->fieldExists('status', $tabelDosen) ? 'status' : null;
        $kolomKategori = $db->fieldExists('kategori', $tabelDosen)
            ? 'kategori'
            : ($db->fieldExists('jenis_ptk', $tabelDosen) ? 'jenis_ptk' : null);
        $kolomUrutan   = $db->fieldExists('urutan', $tabelDosen) ? 'urutan' : null;
        $kolomNama     = $db->fieldExists('nama_lengkap', $tabelDosen)
            ? 'nama_lengkap'
            : ($db->fieldExists('nama', $tabelDosen)
                ? 'nama'
                : ($db->fieldExists('nama_dosen', $tabelDosen) ? 'nama_dosen' : ($this->dosenModel->primaryKey ?? 'id_dosen')));

        $builder = $this->dosenModel;

        if ($kolomStatus !== null) {
            $builder->where($kolomStatus, 'Aktif');
        }

        if (!empty($kategori) && $kolomKategori !== null) {
            $builder->where($kolomKategori, $kategori);
        }

        if ($kolomUrutan !== null) {
            $builder->orderBy($kolomUrutan, 'ASC');
        }

        $dosenList = $builder->orderBy($kolomNama, 'ASC')->findAll();

        $data = array_merge($this->getNavData(), [
            'title'          => 'Dosen & Tenaga Kependidikan - STAI DDI Majene',
            'dosenList'      => $dosenList,
            'dosen_list'     => $dosenList,
            'filterKategori' => $kategori,
        ]);

        return view('pages/profil/dosen', $data);
    }

    public function lembaga(): string
    {
        $lembagaList = $this->lembagaModel
            ->orderBy('id_lembaga', 'ASC')
            ->findAll();

        $data = array_merge($this->getNavData(), [
            'title'        => 'Lembaga & Unit Kerja (LPM/LPPM) - STAI DDI Majene',
            'lembagaList'  => $lembagaList,
            'lembaga_list' => $lembagaList,
            'lembaga'      => $lembagaList,
        ]);

        return view('pages/profil/lembaga', $data);
    }

    public function fasilitas(): string
    {
        $kategori = $this->request->getGet('kategori');

        if (!empty($kategori)) {
            $this->fasilitasModel->where('kategori', $kategori);
        }

        $fasilitasList = $this->fasilitasModel->orderBy('id_fasilitas', 'DESC')->findAll();

        $data = array_merge($this->getNavData(), [
            'title'          => 'Sarana & Prasarana - STAI DDI Majene',
            'fasilitasList'  => $fasilitasList,
            'fasilitas_list' => $fasilitasList,
            'filterKategori' => $kategori,
        ]);

        return view('pages/profil/fasilitas', $data);
    }

    // ==========================================
    // 3. PROGRAM STUDI
    // ==========================================

    public function prodi(): string
    {
        $prodiList = $this->prodiModel
            ->where('status', 'Aktif')
            ->orderBy('nama_prodi', 'ASC')
            ->findAll();

        $data = array_merge($this->getNavData(), [
            'title'      => 'Program Studi - STAI DDI Majene',
            'prodiList'  => $prodiList,
            'prodi_list' => $prodiList,
        ]);

        return view('pages/prodi', $data);
    }

    public function detailProdi($param = null): string
    {
        if (!$param) {
            throw PageNotFoundException::forPageNotFound('Program Studi tidak ditemukan.');
        }

        $field = is_numeric($param) ? 'id_prodi' : 'slug';
        $prodi = $this->prodiModel
            ->where('status', 'Aktif')
            ->where($field, $param)
            ->first();

        if (!$prodi) {
            throw PageNotFoundException::forPageNotFound('Program Studi tidak ditemukan.');
        }

        $prodiLainnya = $this->prodiModel
            ->where('status', 'Aktif')
            ->where('id_prodi !=', $prodi['id_prodi'])
            ->findAll();

        $data = array_merge($this->getNavData(), [
            'title'        => $prodi['nama_prodi'] . ' - STAI DDI Majene',
            'prodi'        => $prodi,
            'prodiLainnya' => $prodiLainnya,
        ]);

        return view('pages/detail_prodi', $data);
    }

    // ==========================================
    // 4. KEMAHASISWAAN (ORMAWA/UKM & PRESTASI) & MITRA KERJA SAMA
    // ==========================================

    public function ukm(): string
    {
        $ukmList = $this->ukmModel
            ->where('status', 'Aktif')
            ->orderBy('nama_ukm', 'ASC')
            ->findAll();

        $data = array_merge($this->getNavData(), [
            'title'    => 'ORMAWA & UKM Mahasiswa - STAI DDI Majene',
            'ukmList'  => $ukmList,
            'ukm_list' => $ukmList,
            'ukm'      => $ukmList,
        ]);

        return view('pages/ukm', $data);
    }

    public function prestasi(): string
    {
        $tingkat = $this->request->getGet('tingkat');

        if (!empty($tingkat)) {
            $this->prestasiModel->where('tingkat', $tingkat);
        }

        $prestasiList = $this->prestasiModel
            ->orderBy('tahun', 'DESC')
            ->orderBy('id_prestasi', 'DESC')
            ->paginate(9, 'prestasi');

        $data = array_merge($this->getNavData(), [
            'title'         => 'Prestasi Mahasiswa, Dosen & Kampus - STAI DDI Majene',
            'prestasiList'  => $prestasiList,
            'prestasi_list' => $prestasiList,
            'prestasi'      => $prestasiList,
            'pager'         => $this->prestasiModel->pager,
            'filterTingkat' => $tingkat,
        ]);

        return view('pages/prestasi', $data);
    }

    public function mitraKerjasama(): string
    {
        $keyword = $this->request->getGet('q');

        if (!empty($keyword)) {
            $this->mitraModel->groupStart()
                ->like('nama_mitra', $keyword)
                ->orLike('bidang_kerjasama', $keyword)
                ->orLike('jenis_mitra', $keyword)
                ->groupEnd();
        }

        $mitraList = $this->mitraModel->orderBy('id_mitra', 'DESC')->findAll();

        $data = array_merge($this->getNavData(), [
            'title'      => 'Mitra Kerja Sama - STAI DDI Majene',
            'mitraList'  => $mitraList,
            'mitra_list' => $mitraList,
            'keyword'    => $keyword,
        ]);

        $viewPath = is_file(APPPATH . 'Views/pages/mitra_kerjasama.php')
            ? 'pages/mitra_kerjasama'
            : 'pages/mitra';

        return view($viewPath, $data);
    }

    public function mitra(): string
    {
        return $this->mitraKerjasama();
    }

    // ==========================================
    // 5. PMB ONLINE (PENERIMAAN MAHASISWA BARU)
    // ==========================================

    public function pmb(): string
    {
        $prodiList = $this->prodiModel
            ->where('status', 'Aktif')
            ->orderBy('nama_prodi', 'ASC')
            ->findAll();

        $data = array_merge($this->getNavData(), [
            'title'      => 'PMB Online - STAI DDI Majene',
            'prodiList'  => $prodiList,
            'prodi_list' => $prodiList,
            'brosurPmb'  => $this->dokumenModel->where('kategori', 'PMB')->where('akses', 'Publik')->findAll(),
        ]);

        return view('pages/pmb', $data);
    }

    public function daftarPmb()
    {
        $rules = [
            'nisn'              => 'required|min_length[10]|max_length[20]',
            'nama_lengkap'      => 'required|min_length[3]|max_length[150]',
            'jenis_kelamin'     => 'required|in_list[L,P]',
            'asal_sekolah'      => 'required',
            'id_prodi_pilihan1' => 'required|numeric',
            'no_hp_mahasiswa'   => 'required',
            'alamat'            => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $noPendaftaran = 'PMB-' . date('Y') . '-' . strtoupper(substr(uniqid(), -5));

        $this->pmbModel->insert([
            'no_pendaftaran'    => $noPendaftaran,
            'nisn'              => $this->request->getPost('nisn'),
            'nik'               => $this->request->getPost('nik'),
            'nama_lengkap'      => $this->request->getPost('nama_lengkap'),
            'jenis_kelamin'     => $this->request->getPost('jenis_kelamin'),
            'tempat_lahir'      => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir'     => $this->request->getPost('tanggal_lahir'),
            'asal_sekolah'      => $this->request->getPost('asal_sekolah'),
            'id_prodi_pilihan1' => $this->request->getPost('id_prodi_pilihan1'),
            'id_prodi_pilihan2' => $this->request->getPost('id_prodi_pilihan2') ?: null,
            'jalur_masuk'       => $this->request->getPost('jalur_masuk') ?: 'Reguler',
            'no_hp_mahasiswa'   => $this->request->getPost('no_hp_mahasiswa'),
            'nama_orang_tua'    => $this->request->getPost('nama_orang_tua'),
            'no_hp_ortu'        => $this->request->getPost('no_hp_ortu'),
            'alamat'            => $this->request->getPost('alamat'),
            'tahun_akademik'    => date('Y') . '/' . (date('Y') + 1),
        ]);

        return redirect()->to('/pmb')->with('success', 'Pendaftaran PMB berhasil! Nomor Pendaftaran Anda: <b>' . $noPendaftaran . '</b>');
    }

    // ==========================================
    // 6. BERITA & PENGUMUMAN
    // ==========================================

    public function berita(): string
    {
        $keyword  = $this->request->getGet('q');
        $kategori = $this->request->getGet('kategori');

        $this->beritaModel->where('status', 'Publish');

        if (!empty($kategori)) {
            $this->beritaModel->where('kategori', $kategori);
        }

        if (!empty($keyword)) {
            $this->beritaModel->groupStart()
                ->like('judul', $keyword)
                ->orLike('isi', $keyword)
                ->orLike('penulis', $keyword)
                ->groupEnd();
        }

        $beritaList = $this->beritaModel->orderBy('tanggal', 'DESC')->paginate(9, 'berita');

        $data = array_merge($this->getNavData(), [
            'title'          => 'Berita & Artikel - STAI DDI Majene',
            'berita'         => $beritaList,
            'beritaList'     => $beritaList,
            'pager'          => $this->beritaModel->pager,
            'keyword'        => $keyword,
            'filterKategori' => $kategori,
        ]);

        return view('pages/berita', $data);
    }

    public function detailBerita($param = null): string
    {
        if (!$param) {
            throw PageNotFoundException::forPageNotFound('Berita tidak ditemukan.');
        }

        $field  = is_numeric($param) ? 'id_berita' : 'slug';
        $berita = $this->beritaModel
            ->where('status', 'Publish')
            ->where($field, $param)
            ->first();

        if (!$berita) {
            throw PageNotFoundException::forPageNotFound('Berita tidak ditemukan.');
        }

        $this->beritaModel->update($berita['id_berita'], [
            'views' => ($berita['views'] ?? 0) + 1,
        ]);

        $beritaTerkini = $this->beritaModel
            ->where('status', 'Publish')
            ->where('id_berita !=', $berita['id_berita'])
            ->orderBy('tanggal', 'DESC')
            ->findAll(5);

        $data = array_merge($this->getNavData(), [
            'title'         => $berita['judul'] . ' - STAI DDI Majene',
            'berita'        => $berita,
            'beritaTerkini' => $beritaTerkini,
        ]);

        return view('pages/detail_berita', $data);
    }

    public function pengumuman(): string
    {
        $keyword = $this->request->getGet('q');

        $this->pengumumanModel->where('status', 'Publish');

        if (!empty($keyword)) {
            $this->pengumumanModel->groupStart()
                ->like('judul', $keyword)
                ->orLike('isi', $keyword)
                ->groupEnd();
        }

        $pengumumanList = $this->pengumumanModel->orderBy('tanggal', 'DESC')->paginate(10, 'pengumuman');

        $data = array_merge($this->getNavData(), [
            'title'          => 'Pengumuman Akademik - STAI DDI Majene',
            'pengumuman'     => $pengumumanList,
            'pengumumanList' => $pengumumanList,
            'pager'          => $this->pengumumanModel->pager,
            'keyword'        => $keyword,
        ]);

        return view('pages/pengumuman', $data);
    }

    public function detailPengumuman($param = null): string
    {
        if (!$param) {
            throw PageNotFoundException::forPageNotFound('Pengumuman tidak ditemukan.');
        }

        $field      = is_numeric($param) ? 'id_pengumuman' : 'slug';
        $pengumuman = $this->pengumumanModel
            ->where('status', 'Publish')
            ->where($field, $param)
            ->first();

        if (!$pengumuman) {
            throw PageNotFoundException::forPageNotFound('Pengumuman tidak ditemukan.');
        }

        $data = array_merge($this->getNavData(), [
            'title'      => $pengumuman['judul'] . ' - STAI DDI Majene',
            'pengumuman' => $pengumuman,
        ]);

        return view('pages/detail_pengumuman', $data);
    }

    // ==========================================
    // 7. GALERI & UNDUHAN DOKUMEN
    // ==========================================

    public function galeri(): string
    {
        $tipe = $this->request->getGet('tipe');

        if (!empty($tipe)) {
            $this->galeriModel->where('tipe', $tipe);
        }

        $galeriList = $this->galeriModel->orderBy('tanggal', 'DESC')->paginate(12, 'galeri');

        $data = array_merge($this->getNavData(), [
            'title'       => 'Galeri Kegiatan - STAI DDI Majene',
            'galeri'      => $galeriList,
            'galeriList'  => $galeriList,
            'galeri_list' => $galeriList,
            'pager'       => $this->galeriModel->pager,
            'filterTipe'  => $tipe,
        ]);

        return view('pages/galeri', $data);
    }

    public function dokumenArsip(): string
    {
        $keyword  = $this->request->getGet('q');
        $kategori = $this->request->getGet('kategori');

        $this->dokumenModel->where('akses', 'Publik');

        if (!empty($kategori)) {
            $this->dokumenModel->where('kategori', $kategori);
        }

        if (!empty($keyword)) {
            $this->dokumenModel->groupStart()
                ->like('judul', $keyword)
                ->orLike('nomor_dokumen', $keyword)
                ->orLike('kategori', $keyword)
                ->groupEnd();
        }

        $dokumenList = $this->dokumenModel->orderBy('id_dokumen', 'DESC')->paginate(10, 'dokumen');

        $data = array_merge($this->getNavData(), [
            'title'          => 'Pusat Unduhan & Dokumen Arsip - STAI DDI Majene',
            'dokumen'        => $dokumenList,
            'dokumenList'    => $dokumenList,
            'pager'          => $this->dokumenModel->pager,
            'keyword'        => $keyword,
            'filterKategori' => $kategori,
        ]);

        return view('pages/dokumen_arsip', $data);
    }

    public function dokumen(): string
    {
        return $this->dokumenArsip();
    }

    public function downloadDokumen($id = null)
    {
        if (!$id) {
            throw PageNotFoundException::forPageNotFound('Dokumen tidak ditemukan.');
        }

        $dokumen = $this->dokumenModel
            ->where('akses', 'Publik')
            ->find($id);

        if (!$dokumen) {
            throw PageNotFoundException::forPageNotFound('Dokumen tidak ditemukan atau bersifat internal.');
        }

        $namaFile = $dokumen['file_dokumen'] ?? $dokumen['nama_file'] ?? $dokumen['file'] ?? '';
        $filePath = FCPATH . 'uploads/dokumen/' . $namaFile;

        if (empty($namaFile) || !is_file($filePath)) {
            return redirect()->back()->with('error', 'File fisik dokumen tidak ditemukan di server.');
        }

        if (array_key_exists('jumlah_unduh', $dokumen)) {
            $this->dokumenModel->update($id, [
                'jumlah_unduh' => ((int) $dokumen['jumlah_unduh']) + 1,
            ]);
        }

        return $this->response->download($filePath, null);
    }
}
