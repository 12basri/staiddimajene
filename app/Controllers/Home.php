<?php

namespace App\Controllers;

use App\Models\BannerModel;
use App\Models\BeritaModel;
use App\Models\DokumenModel;
use App\Models\EkstrakurikulerModel;
use App\Models\FasilitasModel;
use App\Models\GaleriModel;
use App\Models\GtkModel;
use App\Models\JurusanModel;
use App\Models\MitraIndustriModel;
use App\Models\PengumumanModel;
use App\Models\PpdbModel;
use App\Models\PrestasiModel;
use App\Models\ProfilSekolahModel;
use App\Models\SliderModel;
use App\Models\VisiMisiModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    protected ProfilSekolahModel $profilModel;
    protected VisiMisiModel $visiMisiModel;
    protected JurusanModel $jurusanModel;
    protected GtkModel $gtkModel;
    protected EkstrakurikulerModel $ekskulModel;
    protected FasilitasModel $fasilitasModel;
    protected PrestasiModel $prestasiModel;
    protected MitraIndustriModel $mitraModel;
    protected PpdbModel $ppdbModel;
    protected BeritaModel $beritaModel;
    protected PengumumanModel $pengumumanModel;
    protected DokumenModel $dokumenModel;
    protected GaleriModel $galeriModel;
    protected SliderModel $sliderModel;
    protected BannerModel $bannerModel;

    public function __construct()
    {
        helper(['text', 'url', 'number', 'form']);

        $this->profilModel     = new ProfilSekolahModel();
        $this->visiMisiModel   = new VisiMisiModel();
        $this->jurusanModel    = new JurusanModel();
        $this->gtkModel        = new GtkModel();
        $this->ekskulModel     = new EkstrakurikulerModel();
        $this->fasilitasModel  = new FasilitasModel();
        $this->prestasiModel   = new PrestasiModel();
        $this->mitraModel      = new MitraIndustriModel();
        $this->ppdbModel       = new PpdbModel();
        $this->beritaModel     = new BeritaModel();
        $this->pengumumanModel = new PengumumanModel();
        $this->dokumenModel    = new DokumenModel();
        $this->galeriModel     = new GaleriModel();
        $this->sliderModel     = new SliderModel();
        $this->bannerModel     = new BannerModel();
    }

    /**
     * Data global untuk Navbar & Footer (Identitas Sekolah & Daftar Jurusan)
     */
    private function getNavData(): array
    {
        $profilSekolah = $this->profilModel->first() ?? [];
        $navJurusan    = $this->jurusanModel
            ->where('status', 'Aktif')
            ->orderBy('nama_jurusan', 'ASC')
            ->findAll();

        return [
            'profilSekolah' => $profilSekolah,
            'identitas'     => $profilSekolah,
            'navJurusan'    => $navJurusan,
        ];
    }

    // ==========================================
    // 1. HALAMAN BERANDA
    // ==========================================

    public function index(): string
    {
        $db           = \Config\Database::connect();
        $tabelGtk     = $this->gtkModel->table ?? 'gtk';
        $jurusanAktif = $this->jurusanModel->where('status', 'Aktif')->orderBy('id_jurusan', 'ASC')->findAll();
        $mitraAktif   = $this->mitraModel->orderBy('id_mitra', 'DESC')->findAll();

        $totalGtk = $db->fieldExists('status', $tabelGtk)
            ? $this->gtkModel->where('status', 'Aktif')->countAllResults()
            : $this->gtkModel->countAllResults();

        $data = array_merge($this->getNavData(), [
            'title'          => 'SMK YPPP Wonomulyo - Unggul, Berkarakter & Siap Kerja',
            'sliders'        => $this->sliderModel->where('status', 'aktif')->orderBy('urutan', 'ASC')->findAll(),
            'banners'        => $this->bannerModel->where('status', 'aktif')->orderBy('id', 'DESC')->findAll(),
            'jurusan'        => $jurusanAktif,
            'jurusan_list'   => $jurusanAktif,
            'berita'         => $this->beritaModel->where('status', 'Publish')->orderBy('tanggal', 'DESC')->findAll(6),
            'pengumuman'     => $this->pengumumanModel->where('status', 'Publish')->orderBy('tanggal', 'DESC')->findAll(4),
            'prestasi'       => $this->prestasiModel->orderBy('tahun', 'DESC')->orderBy('id_prestasi', 'DESC')->findAll(4),
            'mitra'          => $mitraAktif,
            'mitra_list'     => $mitraAktif,
            'galeri'         => $this->galeriModel->orderBy('tanggal', 'DESC')->findAll(6),

            // Statistik Realtime Sekolah
            'total_jurusan'  => $this->jurusanModel->where('status', 'Aktif')->countAllResults(),
            'total_gtk'      => $totalGtk,
            'total_ekskul'   => $this->ekskulModel->where('status', 'Aktif')->countAllResults(),
            'total_mitra'    => $this->mitraModel->countAllResults(),
            'total_prestasi' => $this->prestasiModel->countAllResults(),
        ]);

        return view('pages/beranda', $data);
    }

    // ==========================================
    // 2. PROFIL SEKOLAH
    // ==========================================

    public function profil(): string
    {
        $profil  = $this->profilModel->first() ?? [];
        $sliders = $this->sliderModel->where('status', 'aktif')->orderBy('urutan', 'ASC')->findAll();

        $data = array_merge($this->getNavData(), [
            'title'     => 'Profil & Gambaran Umum - SMK YPPP Wonomulyo',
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
            'title'     => 'Visi, Misi & Tujuan - SMK YPPP Wonomulyo',
            'visi_misi' => $this->visiMisiModel->orderBy('id_visi', 'DESC')->first() ?? [],
        ]);

        return view('pages/profil/visi_misi', $data);
    }

    public function gtk(): string
    {
        $db       = \Config\Database::connect();
        $tabelGtk = $this->gtkModel->table ?? 'gtk';
        $kategori = $this->request->getGet('kategori');

        // Deteksi otomatis nama kolom yang ada pada tabel GTK
        $kolomStatus   = $db->fieldExists('status', $tabelGtk) ? 'status' : null;
        $kolomKategori = $db->fieldExists('kategori', $tabelGtk)
            ? 'kategori'
            : ($db->fieldExists('jenis_ptk', $tabelGtk) ? 'jenis_ptk' : null);
        $kolomUrutan   = $db->fieldExists('urutan', $tabelGtk) ? 'urutan' : null;
        $kolomNama     = $db->fieldExists('nama', $tabelGtk)
            ? 'nama'
            : ($db->fieldExists('nama_lengkap', $tabelGtk)
                ? 'nama_lengkap'
                : ($db->fieldExists('nama_gtk', $tabelGtk) ? 'nama_gtk' : ($this->gtkModel->primaryKey ?? 'id_gtk')));

        $builder = $this->gtkModel;

        if ($kolomStatus !== null) {
            $builder->where($kolomStatus, 'Aktif');
        }

        if (!empty($kategori) && $kolomKategori !== null) {
            $builder->where($kolomKategori, $kategori);
        }

        if ($kolomUrutan !== null) {
            $builder->orderBy($kolomUrutan, 'ASC');
        }

        $gtkList = $builder->orderBy($kolomNama, 'ASC')->findAll();

        $data = array_merge($this->getNavData(), [
            'title'          => 'Guru & Tenaga Kependidikan - SMK YPPP Wonomulyo',
            'gtkList'        => $gtkList,
            'gtk_list'       => $gtkList,
            'filterKategori' => $kategori,
        ]);

        return view('pages/profil/gtk', $data);
    }

    public function fasilitas(): string
    {
        $kategori = $this->request->getGet('kategori');

        if (!empty($kategori)) {
            $this->fasilitasModel->where('kategori', $kategori);
        }

        $fasilitasList = $this->fasilitasModel->orderBy('id_fasilitas', 'DESC')->findAll();

        $data = array_merge($this->getNavData(), [
            'title'          => 'Sarana & Prasarana - SMK YPPP Wonomulyo',
            'fasilitasList'  => $fasilitasList,
            'fasilitas_list' => $fasilitasList,
            'filterKategori' => $kategori,
        ]);

        return view('pages/profil/fasilitas', $data);
    }

    // ==========================================
    // 3. KOMPETENSI KEAHLIAN (JURUSAN)
    // ==========================================

    public function jurusan(): string
    {
        $jurusanList = $this->jurusanModel
            ->where('status', 'Aktif')
            ->orderBy('nama_jurusan', 'ASC')
            ->findAll();

        $data = array_merge($this->getNavData(), [
            'title'        => 'Kompetensi Keahlian - SMK YPPP Wonomulyo',
            'jurusanList'  => $jurusanList,
            'jurusan_list' => $jurusanList,
        ]);

        return view('pages/jurusan', $data);
    }

    public function detailJurusan($param = null): string
    {
        if (!$param) {
            throw PageNotFoundException::forPageNotFound('Kompetensi keahlian tidak ditemukan.');
        }

        $field   = is_numeric($param) ? 'id_jurusan' : 'slug';
        $jurusan = $this->jurusanModel
            ->where('status', 'Aktif')
            ->where($field, $param)
            ->first();

        if (!$jurusan) {
            throw PageNotFoundException::forPageNotFound('Kompetensi keahlian tidak ditemukan.');
        }

        $jurusanLainnya = $this->jurusanModel
            ->where('status', 'Aktif')
            ->where('id_jurusan !=', $jurusan['id_jurusan'])
            ->findAll();

        $data = array_merge($this->getNavData(), [
            'title'          => $jurusan['nama_jurusan'] . ' - SMK YPPP Wonomulyo',
            'jurusan'        => $jurusan,
            'jurusanLainnya' => $jurusanLainnya,
        ]);

        return view('pages/detail_jurusan', $data);
    }

    // ==========================================
    // 4. KESISWAAN (EKSKUL & PRESTASI) & BKK / MITRA
    // ==========================================

    public function ekstrakurikuler(): string
    {
        $ekskulList = $this->ekskulModel
            ->where('status', 'Aktif')
            ->orderBy('nama_ekskul', 'ASC')
            ->findAll();

        $data = array_merge($this->getNavData(), [
            'title'           => 'Ekstrakurikuler - SMK YPPP Wonomulyo',
            'ekskulList'      => $ekskulList,
            'ekskul_list'     => $ekskulList,
            'ekstrakurikuler' => $ekskulList,
        ]);

        return view('pages/ekstrakurikuler', $data);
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
            'title'         => 'Prestasi Siswa & Sekolah - SMK YPPP Wonomulyo',
            'prestasiList'  => $prestasiList,
            'prestasi_list' => $prestasiList,
            'prestasi'      => $prestasiList,
            'pager'         => $this->prestasiModel->pager,
            'filterTingkat' => $tingkat,
        ]);

        return view('pages/prestasi', $data);
    }

    public function mitraIndustri(): string
    {
        $keyword = $this->request->getGet('q');

        if (!empty($keyword)) {
            $this->mitraModel->groupStart()
                ->like('nama_perusahaan', $keyword)
                ->orLike('bidang_usaha', $keyword)
                ->orLike('kota', $keyword)
                ->groupEnd();
        }

        $mitraList = $this->mitraModel->orderBy('nama_perusahaan', 'ASC')->findAll();

        $data = array_merge($this->getNavData(), [
            'title'      => 'Mitra Industri & BKK - SMK YPPP Wonomulyo',
            'mitraList'  => $mitraList,
            'mitra_list' => $mitraList,
            'keyword'    => $keyword,
        ]);

        $viewPath = is_file(APPPATH . 'Views/pages/mitra_industri.php')
            ? 'pages/mitra_industri'
            : 'pages/mitra';

        return view($viewPath, $data);
    }

    public function mitra(): string
    {
        return $this->mitraIndustri();
    }

    // ==========================================
    // 5. PPDB ONLINE (PENERIMAAN PESERTA DIDIK BARU)
    // ==========================================

    public function ppdb(): string
    {
        $jurusanList = $this->jurusanModel
            ->where('status', 'Aktif')
            ->orderBy('nama_jurusan', 'ASC')
            ->findAll();

        $data = array_merge($this->getNavData(), [
            'title'        => 'PPDB Online - SMK YPPP Wonomulyo',
            'jurusanList'  => $jurusanList,
            'jurusan_list' => $jurusanList,
            'brosurPpdb'   => $this->dokumenModel->where('kategori', 'PPDB')->where('akses', 'Publik')->findAll(),
        ]);

        return view('pages/ppdb', $data);
    }

    public function daftarPpdb()
    {
        $rules = [
            'nisn'                => 'required|min_length[10]|max_length[20]',
            'nama_lengkap'        => 'required|min_length[3]|max_length[150]',
            'jenis_kelamin'       => 'required|in_list[L,P]',
            'asal_sekolah'        => 'required',
            'id_jurusan_pilihan1' => 'required|numeric',
            'no_hp_siswa'         => 'required',
            'alamat'              => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $noPendaftaran = 'PPDB-' . date('Y') . '-' . strtoupper(substr(uniqid(), -5));

        $this->ppdbModel->insert([
            'no_pendaftaran'      => $noPendaftaran,
            'nisn'                => $this->request->getPost('nisn'),
            'nama_lengkap'        => $this->request->getPost('nama_lengkap'),
            'jenis_kelamin'       => $this->request->getPost('jenis_kelamin'),
            'tempat_lahir'        => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir'       => $this->request->getPost('tanggal_lahir'),
            'asal_sekolah'        => $this->request->getPost('asal_sekolah'),
            'id_jurusan_pilihan1' => $this->request->getPost('id_jurusan_pilihan1'),
            'id_jurusan_pilihan2' => $this->request->getPost('id_jurusan_pilihan2') ?: null,
            'no_hp_siswa'         => $this->request->getPost('no_hp_siswa'),
            'nama_orang_tua'      => $this->request->getPost('nama_orang_tua'),
            'no_hp_ortu'          => $this->request->getPost('no_hp_ortu'),
            'alamat'              => $this->request->getPost('alamat'),
            'tahun_ajaran'        => date('Y') . '/' . (date('Y') + 1),
        ]);

        return redirect()->to('/ppdb')->with('success', 'Pendaftaran berhasil! Nomor Pendaftaran Anda: <b>' . $noPendaftaran . '</b>');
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
            'title'          => 'Berita & Artikel - SMK YPPP Wonomulyo',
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

        // Tambah jumlah pembaca (views)
        $this->beritaModel->update($berita['id_berita'], [
            'views' => ($berita['views'] ?? 0) + 1,
        ]);

        $beritaTerkini = $this->beritaModel
            ->where('status', 'Publish')
            ->where('id_berita !=', $berita['id_berita'])
            ->orderBy('tanggal', 'DESC')
            ->findAll(5);

        $data = array_merge($this->getNavData(), [
            'title'         => $berita['judul'] . ' - SMK YPPP Wonomulyo',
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
            'title'          => 'Pengumuman Sekolah - SMK YPPP Wonomulyo',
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
            'title'      => $pengumuman['judul'] . ' - SMK YPPP Wonomulyo',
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
            'title'       => 'Galeri Kegiatan - SMK YPPP Wonomulyo',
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
            'title'          => 'Pusat Unduhan & Dokumen - SMK YPPP Wonomulyo',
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
