<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole(session()->get('role'));
        }

        return view('auth/login');
    }

    public function login()
    {
        $session = session();
        $model = new UserModel();
        $db = \Config\Database::connect(); // ✅ tambahan

        $username = trim($this->request->getPost('username'));
        $password = $this->request->getPost('password');

        if (!$username || !$password) {
            return redirect()->back()->withInput()->with('error', 'Username dan Password wajib diisi');
        }

        $user = $model->where('username', $username)->first();

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'User tidak ditemukan');
        }

        // 🔥 TAMBAHAN: CEK STATUS
        if ($user['status'] == 'nonaktif') {
            return redirect()->back()->withInput()->with('error', 'User nonaktif');
        }

        // ✅ PERBAIKAN UTAMA DI SINI
        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Password salah');
        }

        $session->set([
            'id' => $user['id'],
            'nama' => $user['nama'],
            'role' => $user['role'],
            'isLoggedIn' => true
        ]);

        // ✅ TAMBAHAN: INSERT LOG LOGIN
        $db->table('log')->insert([
            'id_user' => $user['id'],
            'activity' => 'Login berhasil sebagai ' . $user['role']
        ]);

        return $this->redirectByRole($user['role']);
    }

    public function logout()
    {
        $db = \Config\Database::connect(); // ✅ tambahan

        // ✅ TAMBAHAN: INSERT LOG LOGOUT
        if (session()->get('id')) {
            $db->table('log')->insert([
                'id_user' => session()->get('id'),
                'activity' => 'Logout dari sistem'
            ]);
        }

        session()->destroy();
        return redirect()->to('/');
    }

    private function redirectByRole($role)
    {
        switch ($role) {
            case 'owner':
                return redirect()->to('/owner/dashboard');
            case 'admin':
                return redirect()->to('/admin/dashboard');
            case 'kasir':
                return redirect()->to('/kasir/dashboard');
            default:
                return redirect()->to('/');
        }
    }
}