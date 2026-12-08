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
            'title'    => 'Manajemen Pengguna Sistem - STAI DDI Majene',
            'pengguna' => $this->userModel->orderBy('id_user', 'ASC')->findAll(),
        ];

        return view('admin/users/index', $data);
    }

    public function tambah()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Tambah Pengguna - STAI DDI Majene',
        ];

        return view('admin/users/tambah', $data);
    }

    public function simpan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $username = (string) $this->request->getPost('username');
        $email    = (string) $this->request->getPost('email');

        if ($this->userModel->where('username', $username)->orWhere('email', $email)->first()) {
            return redirect()->back()->withInput()->with('error', 'Username atau Email sudah terdaftar.');
        }

        $dataSimpan = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $username,
            'email'        => $email,
            'password'     => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'         => $this->request->getPost('role') ?: 'Humas & Berita',
            'status'       => $this->request->getPost('status') ?: 'Aktif',
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/users', $namaFoto);
            $dataSimpan['foto'] = $namaFoto;
        }

        $this->userModel->insert($dataSimpan);

        return redirect()->to('/admin/users')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/admin/users')->with('error', 'Data pengguna tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Pengguna - STAI DDI Majene',
            'user'  => $user,
        ];

        return view('admin/users/edit', $data);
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

        $dataUpdate = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'email'        => $this->request->getPost('email'),
            'role'         => $this->request->getPost('role') ?: 'Humas & Berita',
            'status'       => $this->request->getPost('status') ?: 'Aktif',
        ];

        $passwordBaru = (string) $this->request->getPost('password');
        if (!empty($passwordBaru)) {
            $dataUpdate['password'] = password_hash($passwordBaru, PASSWORD_DEFAULT);
        }

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/users', $namaFoto);
            $dataUpdate['foto'] = $namaFoto;

            if (!empty($user['foto']) && file_exists('uploads/users/' . $user['foto'])) {
                @unlink('uploads/users/' . $user['foto']);
            }
        }

        $this->userModel->update($id, $dataUpdate);

        return redirect()->to('/admin/users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        if ((int) $id === (int) session()->get('id_user')) {
            return redirect()->to('/admin/users')->with('error', 'Tidak dapat menghapus akun yang sedang aktif digunakan.');
        }

        $user = $this->userModel->find($id);
        if ($user) {
            if (!empty($user['foto']) && file_exists('uploads/users/' . $user['foto'])) {
                @unlink('uploads/users/' . $user['foto']);
            }
            $this->userModel->delete($id);
        }

        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil dihapus.');
    }
}
