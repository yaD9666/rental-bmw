<!DOCTYPE html>
<html>
<head>
    <title>Data Mobil</title>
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
            background-color: #f5f6fa;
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

        .menu a.active {
            background: #1c6ea4;
        }

        .menu i {
            margin-right: 10px;
        }

        .user {
            padding: 20px;
        }

        .logout {
            color: red;
            float: right;
        }

        .content {
            flex: 1;
            padding: 30px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn {
            background: #1c6ea4;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            margin-top: 20px;
            background: #eee;
            border-radius: 8px;
        }

        th, td {
            padding: 15px;
        }

        .status {
            background: #cde5dc;
            padding: 5px 10px;
            border-radius: 10px;
        }

        img {
            width: 80px;
            border-radius: 8px;
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: #fff;
            padding: 30px;
            width: 400px;
            border-radius: 10px;
        }

        .modal-content h2 {
            margin-bottom: 20px;
        }

        .modal-content input,
        .modal-content select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .modal-content button {
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-save {
            background: #1c6ea4;
            color: white;
        }

        .btn-cancel {
            background: #ccc;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div>
        <div class="logo">M3XR</div>

        <div class="menu">
            <a href="<?= base_url('admin/dashboard') ?>">
                <i class="fas fa-th-large"></i> Dashboard
            </a>

            <a href="<?= base_url('admin/mobil') ?>" class="active">
                <i class="fas fa-car"></i> Data Mobil
            </a>
        </div>
    </div>

    <div class="user">
        <?= session()->get('nama') ?>
        <a href="<?= base_url('logout') ?>" class="logout">
            <i class="fas fa-sign-out-alt"></i>
        </a>
    </div>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="top">
        <h1>Data Mobil</h1>
        <button class="btn" onclick="openModal()">+ Tambah Mobil</button>
    </div>

    <table>
        <tr>
            <th>GAMBAR</th>
            <th>NAMA MOBIL</th>
            <th>PLAT</th>
            <th>HARGA/HARI</th>
            <th>STATUS</th>
            <th>AKSI</th>
        </tr>

        <?php foreach ($mobil as $m): ?>
        <tr>
            <td>
                <img src="<?= base_url('uploads/' . $m['gambar']) ?>">
            </td>
            <td><?= $m['nama_mobil'] ?></td>
            <td><?= $m['plat'] ?? '-' ?></td>
            <td>Rp <?= number_format($m['harga_sewa']) ?></td>
            <td><span class="status"><?= $m['status'] ?></span></td>
            <td><a href="#">Edit</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<!-- MODAL TAMBAH MOBIL -->
<div class="modal" id="modal">
    <div class="modal-content">
        <h2>Tambah Mobil</h2>

        <form action="<?= base_url('admin/mobil/simpan') ?>" method="post" enctype="multipart/form-data">
            <input type="text" name="nama_mobil" placeholder="Nama Mobil" required>
            <input type="text" name="plat" placeholder="Plat Nomor" required>
            <input type="number" name="harga_sewa" placeholder="Harga Sewa" required>

            <input type="file" name="gambar" required>

            <select name="status">
                <option value="tersedia">Tersedia</option>
                <option value="terpakai">Terpakai</option>
                <option value="rusak">Rusak</option>
            </select>

            <button type="submit" class="btn-save">Simpan</button>
            <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
        </form>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('modal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('modal').style.display = 'none';
}
</script>

</body>
</html>