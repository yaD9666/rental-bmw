<?php

namespace App\Controllers;

class Owner extends BaseController
{
    public function index()
    {
        // cek login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        // cek role
        if (session()->get('role') !== 'owner') {
            return redirect()->to('/');
        }

        // tampilkan dashboard
        return view('owner/dashboard');
    }
}