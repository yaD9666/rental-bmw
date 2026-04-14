<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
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

        .sidebar .logo {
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
            transition: 0.3s;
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

        .user-name {
            font-weight: bold;
        }

        .logout {
            color: #ff4d4d;
            text-decoration: none;
            float: right;
        }

        .content {
            flex: 1;
            padding: 30px;
        }

        .content h1 {
            margin-bottom: 25px;
            color: #2c3e50;
        }

        .cards {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            flex: 1;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            color: #7f8c8d;
            font-weight: normal;
        }

        .card h2 {
            color: #1c6ea4;
            margin-top: 10px;
            font-size: 28px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .grid div {
            background: white;
            padding: 10px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        .grid div:hover {
            transform: scale(1.03);
        }

        .grid img {
            width: 100%;
            height: 180px;          
            object-fit: cover;      
            border-radius: 10px;
        }

        .grid p {
            margin-top: 10px;
            font-weight: bold;
            color: #2c3e50;
        }

        .grid small {
            display: block;
            margin-top: 4px;
            color: #27ae60;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div>
            <div class="logo">M3XR</div>

            <div class="menu">
               <a href="<?= base_url('admin/dashboard') ?>" class="active">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>

              <a href="<?= base_url('admin/mobil') ?>">
                     <i class="fas fa-car"></i> Data Mobil
               </a>

              <a href="<?= base_url('admin/user') ?>">
                    <i class="fas fa-user"></i> Kelola User
                </a>
            </div>
        </div>

        <div class="user">
            <div class="user-name">
                <?= session()->get('nama') ?>
            </div>
            <small>Admin</small>

            <a href="<?= base_url('logout') ?>" class="logout">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>

    <div class="content">
        <h1>Dashboard</h1>

        <div class="cards">
            <div class="card">
                <h3>Total Mobil</h3>
                <h2><?= $total_mobil ?></h2>
            </div>

            <div class="card">
                <h3>Mobil Tersedia</h3>
                <h2><?= $mobil_tersedia ?></h2>
            </div>

            <div class="card">
                <h3>Total Transaksi Berjalan</h3>
                <h2><?= $transaksi ?? 0 ?></h2>
            </div>
        </div>

        <div class="grid">
            <?php foreach ($mobil as $m): ?>
                <div>
                    <img src="<?= base_url('uploads/' . $m['gambar']) ?>">
                    <p><?= $m['nama_mobil'] ?></p>
                    <small>Rp <?= number_format($m['harga_sewa']) ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</body>
</html>