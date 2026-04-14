<?php

namespace App\Controllers;

use App\Models\MobilModel;
use App\Models\UserModel; 

class Admin extends BaseController
{
    protected $userModel; 

    public function __construct() 
    {
        $this->userModel = new UserModel();
    }

    // 🔥 FUNCTION SIMPAN LOG
    private function simpanLog($activity)
    {
        $db = \Config\Database::connect();

        $db->table('log')->insert([
            'id_user' => session()->get('id'),
            'activity' => $activity,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        if (session()->get('role') !== 'admin') {
            return redirect()->to('/');
        }

        $db = \Config\Database::connect();

        $mobilModel = new MobilModel();

        $data = [
            'total_mobil' => $mobilModel->countAll(),
            'mobil_tersedia' => $mobilModel->where('status', 'tersedia')->countAllResults(),
            'mobil' => $mobilModel->findAll(),

            // ✅ FIX: TOTAL TRANSAKSI BERJALAN
            'transaksi' => $db->table('transactions')->countAllResults()
        ];

        return view('admin/dashboard', $data);
    }

    public function mobil()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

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

        // 🔥 LOG
        $this->simpanLog('Admin menambahkan mobil: ' . $this->request->getPost('nama_mobil'));

        return redirect()->to('/admin/mobil');
    }

    public function updateMobil()
    {
        $id = $this->request->getPost('id');

        $file = $this->request->getFile('gambar');
        $namaFile = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFile = $file->getRandomName();
            $file->move('uploads/', $namaFile);
        }

        $data = [
            'nama_mobil' => $this->request->getPost('nama_mobil'),
            'plat' => $this->request->getPost('plat'),
            'harga_sewa' => $this->request->getPost('harga_sewa'),
            'status' => $this->request->getPost('status'),
        ];

        if ($namaFile) {
            $data['gambar'] = $namaFile;
        }

        $db = \Config\Database::connect();
        $db->table('mobil')->where('id', $id)->update($data);

        // 🔥 LOG
        $this->simpanLog('Admin mengedit mobil: ' . $this->request->getPost('nama_mobil'));

        return redirect()->to('/admin/mobil');
    }

    public function user()
    {
        $db = \Config\Database::connect();
        $users = $db->table('users')->get()->getResultArray();

        return view('admin/kelola_user', [
            'users' => $users
        ]);
    }

    public function simpanUser()
    {
        $this->userModel->save([
            'username' => $this->request->getPost('username'),
            'nama'     => $this->request->getPost('nama'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getPost('role'),
            'status'   => 'aktif'
        ]);

        // 🔥 LOG
        $this->simpanLog('Admin menambahkan user: ' . $this->request->getPost('nama'));

        return redirect()->to('/admin/user');
    }

    public function nonaktif($id)
    {
        if(session()->get('id') == $id){
            return redirect()->back();
        }

        $this->userModel->update($id, ['status' => 'nonaktif']);

        // 🔥 LOG
        $this->simpanLog('Admin menonaktifkan user ID: ' . $id);

        return redirect()->back();
    }

    public function aktif($id)
    {
        $this->userModel->update($id, ['status' => 'aktif']);

        // 🔥 LOG
        $this->simpanLog('Admin mengaktifkan user ID: ' . $id);

        return redirect()->back();
    }
}