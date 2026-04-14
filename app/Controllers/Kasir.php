<?php

namespace App\Controllers;

class Kasir extends BaseController
{
    // 🔥 FUNCTION LOG AKTIVITAS
    private function logActivity($activity)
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

        if (session()->get('role') !== 'kasir') {
            return redirect()->to('/');
        }

        $db = \Config\Database::connect();

        $data['total_mobil'] = $db->table('mobil')->countAll();

        $data['mobil_tersedia'] = $db->table('mobil')
            ->where('status', 'tersedia')
            ->countAllResults();

        $data['mobil'] = $db->table('mobil')->get()->getResultArray();

        // ✅ FIX UTAMA DI SINI
        $data['transaksi'] = $db->table('transactions')->countAllResults();

        return view('kasir/dashboard', $data);
    }

    public function transaksi()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        if (session()->get('role') !== 'kasir') {
            return redirect()->to('/');
        }

        $db = \Config\Database::connect();

        $data['mobil'] = $db->table('mobil')->get()->getResultArray();

        $data['transaksi'] = $db->table('transactions')
            ->join('mobil', 'mobil.id = transactions.id_mobil')
            ->select('transactions.*, mobil.nama_mobil')
            ->get()
            ->getResultArray();

        $data['riwayat'] = $db->table('riwayat_transaksi')
            ->get()
            ->getResultArray();

        return view('kasir/transaksi', $data);
    }

    public function simpanTransaksi()
    {
        $db = \Config\Database::connect();

        $data = [
            'kode_transaksi' => 'TRX' . time(),
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'nik' => $this->request->getPost('nik'),
            'no_hp' => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat'),
            'id_mobil' => $this->request->getPost('id_mobil'),
            'tanggal_mulai' => $this->request->getPost('tanggal_mulai'),
            'tanggal_selesai' => $this->request->getPost('tanggal_selesai'),
            'dp' => $this->request->getPost('dp'),
            'total_akhir' => 0,
            'status' => 'proses'
        ];

        $ktp = $this->request->getFile('ktp');
        if ($ktp && $ktp->isValid()) {
            $namaKtp = $ktp->getRandomName();
            $ktp->move('uploads/ktp', $namaKtp);
            $data['ktp'] = $namaKtp;
        }

        $sim = $this->request->getFile('sim');
        if ($sim && $sim->isValid()) {
            $namaSim = $sim->getRandomName();
            $sim->move('uploads/sim', $namaSim);
            $data['sim'] = $namaSim;
        }

        $db->table('transactions')->insert($data);

        $this->logActivity('Kasir menambahkan transaksi baru: ' . $data['kode_transaksi']);

        return redirect()->to('/kasir/transaksi');
    }

    public function selesai()
    {
        $db = \Config\Database::connect();

        $transaksi = $db->table('transactions')
            ->join('mobil', 'mobil.id = transactions.id_mobil')
            ->select('transactions.*, mobil.nama_mobil')
            ->orderBy('transactions.id', 'DESC')
            ->get()
            ->getRowArray();

        $data = [
            'nama_pelanggan' => $transaksi['nama_pelanggan'],
            'nik' => $transaksi['nik'],
            'no_hp' => $transaksi['no_hp'],
            'alamat' => $transaksi['alamat'],
            'nama_mobil' => $transaksi['nama_mobil'],

            'total_tagihan' => $this->request->getPost('total_tagihan'),
            'denda_terlambat' => $this->request->getPost('denda_terlambat'),
            'denda_kerusakan' => $this->request->getPost('denda_kerusakan'),
            'kembalian' => $this->request->getPost('kembalian'),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $db->table('riwayat_transaksi')->insert($data);

        $db->table('mobil')
            ->where('id', $transaksi['id_mobil'])
            ->update(['status' => 'tersedia']);

        $db->table('transactions')
            ->where('id', $transaksi['id'])
            ->delete();

        $this->logActivity(
            'Kasir menyelesaikan transaksi & mencetak struk: ' .
            $transaksi['nama_pelanggan'] . ' - ' . $transaksi['nama_mobil']
        );

        return redirect()->to('/kasir/transaksi');
    }

    public function deleteRiwayat()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        if (session()->get('role') !== 'kasir') {
            return redirect()->to('/');
        }

        $id = $this->request->getPost('id');

        $db = \Config\Database::connect();

        $db->table('riwayat_transaksi')->delete(['id' => $id]);

        $this->logActivity('Kasir menghapus riwayat transaksi ID: ' . $id);

        return redirect()->to('/kasir/transaksi');
    }
}