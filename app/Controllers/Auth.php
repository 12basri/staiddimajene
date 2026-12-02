<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByLevel((string) session()->get('level'));
        }
        return view('auth/login');
    }

    public function process()
    {
        $session = session();
        $db      = \Config\Database::connect();

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        // 1. Cari user berdasarkan username terlebih dahulu
        $user = $db->table('users')
            ->where('username', $username)
            ->get()
            ->getRowArray();

        if ($user) {
            // 2. Pastikan status akun Aktif (aman terhadap perbedaan huruf besar/kecil)
            if (strtolower((string) ($user['status'] ?? '')) !== 'aktif') {
                $session->setFlashdata('error', 'Akun Anda berstatus Nonaktif. Silakan hubungi Administrator.');
                return redirect()->to('/login');
            }

            // 3. Verifikasi password: cek hash BCrypt (user baru) ATAU plain-text (akun bawaan lama)
            $isPasswordValid = password_verify($password, (string) $user['password'])
                || ($password === (string) $user['password']);

            if ($isPasswordValid) {
                $levelUser = trim((string) ($user['level'] ?? 'Admin'));

                $sessionData = [
                    'id_user'      => $user['id'],
                    'nama_lengkap' => $user['nama_lengkap'],
                    'username'     => $user['username'],
                    'email'        => $user['email'],
                    'level'        => $levelUser,
                    'foto'         => $user['foto'] ?? 'default.png',
                    'isLoggedIn'   => true,
                ];
                $session->set($sessionData);

                return $this->redirectByLevel($levelUser);
            }
        }

        $session->setFlashdata('error', 'Username atau Password salah.');
        return redirect()->to('/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    /**
     * Arahkan halaman tujuan sesuai level akun
     */
    private function redirectByLevel(string $level)
    {
        if (strtolower(trim($level)) === 'super admin') {
            return redirect()->to('/dashboard');
        }

        // Level Admin / Humas / Redaksi diarahkan ke Dashboard Humas
        return redirect()->to('/dasboard-humas');
    }
}
