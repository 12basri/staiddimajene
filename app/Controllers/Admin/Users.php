<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Users extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title'    => 'Manajemen Pengguna - SMK YPPP Wonomulyo',
            'userList' => $this->userModel->orderBy('nama_lengkap', 'ASC')->findAll(),
        ];

        return view('admin/users/index', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $username = trim((string) $this->request->getPost('username'));
        $cekUser  = $this->userModel->where('username', $username)->first();
        if ($cekUser) {
            return redirect()->to('/admin/users')->with('error', 'Username sudah digunakan, silakan pilih username lain.');
        }

        $dataSimpan = [
            'nama_lengkap' => trim((string) $this->request->getPost('nama_lengkap')),
            'username'     => $username,
            'email'        => trim((string) $this->request->getPost('email')) ?: null,
            'no_hp'        => trim((string) $this->request->getPost('no_hp')) ?: null,
            'password'     => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'level'        => $this->request->getPost('level') ?? $this->request->getPost('role') ?? 'Admin',
            'status'       => $this->request->getPost('status') ?? 'Aktif',
        ];

        $this->userModel->insert($dataSimpan);

        return redirect()->to('/admin/users')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/admin/users')->with('error', 'Data pengguna tidak ditemukan.');
        }

        $username = trim((string) $this->request->getPost('username'));
        $cekUser  = $this->userModel->where('username', $username)->where('id !=', $id)->first();
        if ($cekUser) {
            return redirect()->to('/admin/users')->with('error', 'Username sudah digunakan oleh pengguna lain.');
        }

        $dataUpdate = [
            'nama_lengkap' => trim((string) $this->request->getPost('nama_lengkap')),
            'username'     => $username,
            'email'        => trim((string) $this->request->getPost('email')) ?: null,
            'no_hp'        => trim((string) $this->request->getPost('no_hp')) ?: null,
            'level'        => $this->request->getPost('level') ?? $this->request->getPost('role') ?? 'Admin',
            'status'       => $this->request->getPost('status') ?? 'Aktif',
        ];

        $passwordBaru = (string) $this->request->getPost('password');
        if ($passwordBaru !== '') {
            $dataUpdate['password'] = password_hash($passwordBaru, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $dataUpdate);

        return redirect()->to('/admin/users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $currentUserId = session()->get('id_user') ?? session()->get('id');
        if ((string) $currentUserId === (string) $id) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan login.');
        }

        if ($this->userModel->find($id)) {
            $this->userModel->delete($id);
        }

        return redirect()->to('/admin/users')->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
