<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        // kalau sudah login, redirect sesuai role
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole(session()->get('role'));
        }

        return view('auth/login');
    }

    public function login()
    {
        $session = session();
        $model = new UserModel();

        // ambil input
        $username = trim($this->request->getPost('username'));
        $password = $this->request->getPost('password');

        // validasi sederhana
        if (!$username || !$password) {
            return redirect()->back()->withInput()->with('error', 'Username dan Password wajib diisi');
        }

        // cari user
        $user = $model->where('username', $username)->first();

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'User tidak ditemukan');
        }

        // cek password
        if ($password != $user['password']) {
            return redirect()->back()->withInput()->with('error', 'Password salah');
        }

        // set session
        $session->set([
            'id' => $user['id'],
            'nama' => $user['nama'],
            'role' => $user['role'],
            'isLoggedIn' => true
        ]);

        // redirect sesuai role
        return $this->redirectByRole($user['role']);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }

    // 🔥 fungsi helper redirect role (biar clean)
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