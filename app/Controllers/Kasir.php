<?php

namespace App\Controllers;

class Kasir extends BaseController
{
    public function index()
    {
        // cek login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        // cek role
        if (session()->get('role') !== 'kasir') {
            return redirect()->to('/');
        }

        return view('kasir/dashboard');
    }
}