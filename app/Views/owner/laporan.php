<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            display: flex;
            background: linear-gradient(135deg, #eef2f7, #f8fafc);
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #0b3553;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .logo {
            padding: 20px;
            font-size: 26px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .menu {
            padding: 20px;
        }

        .menu a {
            display: flex;
            align-items: center;
            padding: 12px;
            margin-bottom: 10px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .menu a:hover {
            background: #145a8d;
        }

        .menu a.active {
            background: #1c6ea4;
        }

        .menu i {
            margin-right: 10px;
        }

        .user {
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        .logout {
            float: right;
            color: #ff4d4d;
        }

        .content {
            flex: 1;
            padding: 30px;
        }

        h1 {
            margin-bottom: 5px;
            color: #2c3e50;
        }

        .subtitle {
            color: #7f8c8d;
            margin-bottom: 20px;
        }

        .filter-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .filter-box input, .filter-box select {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-primary {
            background: #1c6ea4;
            color: white;
        }

        .btn-reset {
            background: #ccc;
        }

        .cards {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 20px;
            flex: 1;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        }

        .card h3 {
            color: #7f8c8d;
            font-weight: normal;
        }

        .card h2 {
            margin-top: 10px;
            color: #1c6ea4;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background: #f4f6f9;
        }

        tr:hover {
            background: #f9fbfd;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .success {
            background: #d4edda;
            color: #2e7d32;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

    </style>
</head>
<body>

<div class="sidebar">
    <div>
        <div class="logo">M3XR</div>

        <div class="menu">
            <a href="<?= base_url('owner/dashboard') ?>">
                <i class="fas fa-th-large"></i> Dashboard
            </a>

            <a href="<?= base_url('owner/activity_log') ?>">
                <i class="fas fa-file-alt"></i> Activity Log
            </a>

            <a href="<?= base_url('owner/laporan') ?>" class="active">
                <i class="fas fa-chart-pie"></i> Laporan
            </a>
        </div>
    </div>

    <div class="user">
        <b><?= session()->get('nama') ?></b><br>
        <small>Owner</small>

        <a href="<?= base_url('logout') ?>" class="logout">
            <i class="fas fa-sign-out-alt"></i>
        </a>
    </div>
</div>

<div class="content">
    <h1>Laporan Transaksi</h1>
    <div class="subtitle">Filter berdasarkan tanggal & status</div>

    <!-- FILTER -->
    <form method="get" class="filter-box">
        <input type="date" name="start" value="<?= $_GET['start'] ?? '' ?>">

        <!-- 🔥 FILTER STATUS -->
        <select name="status">
            <option value="">Semua Status</option>
            <option value="pending" <?= (($_GET['status'] ?? '') == 'pending') ? 'selected' : '' ?>>Pending</option>
            <option value="selesai" <?= (($_GET['status'] ?? '') == 'selesai') ? 'selected' : '' ?>>Selesai</option>
        </select>

        <button class="btn btn-primary">
            <i class="fas fa-search"></i> Filter
        </button>

        <a href="<?= base_url('owner/laporan') ?>" class="btn btn-reset">
            Reset
        </a>
    </form>

    <!-- CARDS -->
    <div class="cards">
        <div class="card">
            <h3>Total Transaksi</h3>
            <h2><?= $total_transaksi ?></h2>
        </div>

        <div class="card">
            <h3>Total Pendapatan</h3>
            <h2>Rp <?= number_format($total_pendapatan) ?></h2>
        </div>

        <div class="card">
            <h3>Pending</h3>
            <h2><?= $total_pending ?></h2>
        </div>

        <div class="card">
            <h3>Rata-rata</h3>
            <h2>Rp <?= number_format($rata2) ?></h2>
        </div>
    </div>

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Mobil</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>

        <?php if (empty($transaksi) && empty($laporan)): ?>
            <tr>
                <td colspan="6" style="text-align:center; padding:20px;">
                    Tidak ada data
                </td>
            </tr>
        <?php endif; ?>

        <!-- 🔥 PENDING -->
        <?php if (!empty($transaksi)): ?>
        <?php foreach ($transaksi as $t): ?>
        <tr>
            <td><?= $t['id'] ?></td>
            <td><?= isset($t['tanggal_mulai']) ? date('d-m-Y', strtotime($t['tanggal_mulai'])) : '-' ?></td>
            <td><?= $t['nama_pelanggan'] ?? '-' ?></td>
            <td><?= $t['nama_mobil'] ?? '-' ?></td>
            <td>
                <?php
                    $tglMulai = strtotime($t['tanggal_mulai']);
                    $tglSelesai = strtotime($t['tanggal_selesai']);
                    $durasi = ceil(($tglSelesai - $tglMulai) / (60 * 60 * 24));
                    if ($durasi <= 0) $durasi = 1;
                    $total = $durasi * 3000000;
                ?>
                Rp <?= number_format($total) ?>
            </td>
            <td><span class="badge pending">Pending</span></td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>

        <!-- ✅ SELESAI -->
        <?php if (!empty($laporan)): ?>
        <?php foreach ($laporan as $l): ?>
        <tr>
            <td><?= $l['id'] ?></td>
            <td><?= date('d-m-Y', strtotime($l['created_at'])) ?></td>
            <td><?= $l['nama_pelanggan'] ?></td>
            <td><?= $l['nama_mobil'] ?? '-' ?></td>
            <td>Rp <?= number_format($l['total_tagihan']) ?></td>
            <td><span class="badge success">Selesai</span></td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>

        </tbody>
    </table>

</div>

</body>
</html>