<?php

namespace App\Controllers;

use App\Models\MobilModel;

class Admin extends BaseController
{
    public function index()
    {
        // cek login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        // cek role
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/');
        }

        //  AMBIL DATA MOBIL
        $mobilModel = new MobilModel();

        $data = [
            'total_mobil' => $mobilModel->countAll(),
            'mobil_tersedia' => $mobilModel->where('status', 'tersedia')->countAllResults(),
            'mobil' => $mobilModel->findAll()
        ];

        return view('admin/dashboard', $data);
    }

    // TAMBAHAN UNTUK HALAMAN DATA MOBIL
    public function mobil()
    {
        // cek login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        // cek role
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/');
        }

        $mobilModel = new MobilModel();

        $data = [
            'mobil' => $mobilModel->findAll()
        ];

        return view('admin/data_mobil', $data);
    }


   public function simpanMobil()
{
    $file = $this->request->getFile('gambar');
    $namaFile = $file->getRandomName();
    $file->move('uploads/', $namaFile);

    $db = \Config\Database::connect();
    $builder = $db->table('mobil');

    $builder->insert([
        'nama_mobil' => $this->request->getPost('nama_mobil'),
        'plat' => $this->request->getPost('plat'),
        'harga_sewa' => $this->request->getPost('harga_sewa'),
        'status' => $this->request->getPost('status'),
        'gambar' => $namaFile
    ]);

    return redirect()->to('/admin/mobil');
}
}