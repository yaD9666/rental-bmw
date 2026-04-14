<?php

namespace App\Controllers;

use App\Models\MobilModel;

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

        // load model
        $mobilModel = new MobilModel();

        // 🔥 koneksi database
        $db = \Config\Database::connect();

        // 🔥 total riwayat (selesai)
        $totalRiwayat = $db->table('riwayat_transaksi')->countAllResults();

        // 🔥 total transaksi berjalan (dari kasir)
        $totalTransaksiBerjalan = $db->table('transactions')->countAllResults();

        // ambil data
        $data = [
            'total_mobil' => $mobilModel->countAll(),
            'mobil_tersedia' => $mobilModel->where('status', 'tersedia')->countAllResults(),
            'total_riwayat' => $totalRiwayat,
            'total_transaksi_berjalan' => $totalTransaksiBerjalan, // 🔥 tambahan
            'mobil' => $mobilModel->findAll()
        ];

        return view('owner/dashboard', $data);
    }

    public function activity_log()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        if (session()->get('role') !== 'owner') {
            return redirect()->to('/');
        }

        $db = \Config\Database::connect();

        $log = $db->table('log')
            ->select('log.*, users.nama, users.username, users.role')
            ->join('users', 'users.id = log.id_user')
            ->orderBy('log.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('owner/activity_log', ['log' => $log]);
    }

    public function delete_log()
    {
        $id = $this->request->getPost('id');

        $db = \Config\Database::connect();
        $db->table('log')->delete(['id' => $id]);

        return redirect()->to('owner/activity_log');
    }

    public function laporan()
    {
        $db = \Config\Database::connect();

        $start = $this->request->getGet('start');
        $status = $this->request->getGet('status');

        // =========================
        // RIWAYAT (SELESAI)
        // =========================
        $builderRiwayat = $db->table('riwayat_transaksi');

        if ($start) {
            $builderRiwayat->where('DATE(created_at)', $start);
        }

        if ($status === 'pending') {
            $laporan = [];
        } else {
            $laporan = $builderRiwayat->get()->getResultArray();
        }

        $total_transaksi = count($laporan);
        $total_pendapatan = array_sum(array_column($laporan, 'total_tagihan') ?: [0]);

        // =========================
        // TRANSAKSI (PENDING)
        // =========================
        $builderPending = $db->table('transactions t');

        if ($start) {
            $builderPending->where('DATE(t.tanggal_mulai)', $start);
        }

        if ($status === 'selesai') {
            $transaksi = [];
        } else {
            $transaksi = $builderPending
                ->select('t.*, m.nama_mobil')
                ->join('mobil m', 'm.id = t.id_mobil', 'left')
                ->get()
                ->getResultArray();
        }

        // =========================
        // COUNT PENDING
        // =========================
        $builderCount = $db->table('transactions');

        if ($start) {
            $builderCount->where('DATE(tanggal_mulai)', $start);
        }

        $total_pending = $builderCount->countAllResults();

        // =========================
        // RATA-RATA
        // =========================
        $rata2 = $total_transaksi ? $total_pendapatan / $total_transaksi : 0;

        return view('owner/laporan', [
            'laporan' => $laporan,
            'transaksi' => $transaksi,
            'total_transaksi' => $total_transaksi,
            'total_pendapatan' => $total_pendapatan,
            'total_pending' => $total_pending,
            'rata2' => $rata2
        ]);
    }
}