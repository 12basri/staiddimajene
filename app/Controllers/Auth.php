<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole((string) (session()->get('role') ?? session()->get('level')));
        }
        return view('auth/login');
    }

    public function process()
    {
        $session = session();
        $db      = \Config\Database::connect();

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        // 1. Cari user berdasarkan username atau email
        $user = $db->table('users')
            ->groupStart()
            ->where('username', $username)
            ->orWhere('email', $username)
            ->groupEnd()
            ->get()
            ->getRowArray();

        if ($user) {
            // 2. Pastikan status akun Aktif
            if (strtolower((string) ($user['status'] ?? '')) !== 'aktif') {
                $session->setFlashdata('error', 'Akun Anda berstatus Nonaktif. Silakan hubungi Administrator STAI DDI Majene.');
                return redirect()->to('/login');
            }

            // 3. Verifikasi password: cek hash BCrypt (user baru) ATAU plain-text (akun bawaan lama)
            $isPasswordValid = password_verify($password, (string) $user['password'])
                || ($password === (string) $user['password']);

            if ($isPasswordValid) {
                // Mendukung kolom 'role' (tabel baru) maupun 'level' (jika masih ada struktur lama)
                $roleUser = trim((string) ($user['role'] ?? $user['level'] ?? 'Humas & Berita'));

                // Update waktu login terakhir (last_login)
                $db->table('users')
                    ->where('id_user', $user['id_user'])
                    ->update(['last_login' => date('Y-m-d H:i:s')]);

                $sessionData = [
                    'id_user'      => $user['id_user'],
                    'nama_lengkap' => $user['nama_lengkap'],
                    'username'     => $user['username'],
                    'email'        => $user['email'],
                    'role'         => $roleUser,
                    'level'        => $roleUser, // Alias agar tetap kompatibel dengan view lama
                    'foto'         => $user['foto'] ?? 'default.png',
                    'isLoggedIn'   => true,
                ];
                $session->set($sessionData);

                return $this->redirectByRole($roleUser);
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
     * Arahkan halaman tujuan sesuai role akun STAI DDI Majene
     */
    private function redirectByRole(string $role)
    {
        $normalizedRole = strtolower(trim($role));

        // Super Admin, Admin Akademik, Panitia PMB, dan Operator Prodi diarahkan ke Dashboard Utama
        if (in_array($normalizedRole, ['super admin', 'admin akademik', 'panitia pmb', 'operator prodi'])) {
            return redirect()->to('/admin/dashboard');
        }

        // Role Humas & Berita diarahkan ke Dashboard Humas
        return redirect()->to('/dashboard-humas');
    }
}
