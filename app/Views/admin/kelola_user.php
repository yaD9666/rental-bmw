<!DOCTYPE html>
<html>
<head>
    <title>Kelola User</title>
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

        /* SIDEBAR (SAMA PERSIS) */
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

        .menu a.active {
            background: #1c6ea4;
        }

        .menu a:hover {
            background: #145a8d;
        }

        .menu i {
            margin-right: 10px;
        }

        .user {
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        .logout {
            color: #ff4d4d;
            float: right;
        }

        /* CONTENT */
        .content {
            flex: 1;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn {
            background: #1c6ea4;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #145a8d;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        th {
            background: #1c6ea4;
            color: white;
        }

        td:nth-child(3) {
            text-align: left;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 6px;
            color: white;
        }

        .admin { background: #3498db; }
        .kasir { background: #2ecc71; }
        .owner { background: #9b59b6; }

        /* 🔥 TAMBAHAN UNTUK NONAKTIF */
        .nonaktif-row {
            background-color: #f1f1f1;
            color: #999;
        }

        .nonaktif-badge {
            background: #7f8c8d;
        }

        .aksi i {
            margin: 0 5px;
            cursor: pointer;
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }

        .modal-content {
            background: white;
            padding: 20px;
            width: 400px;
            margin: 100px auto;
            border-radius: 10px;
        }

        input, select {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
        }

    </style>
</head>
<body>

<div class="sidebar">
    <div>
        <div class="logo">M3XR</div>

        <div class="menu">
            <a href="<?= base_url('admin/dashboard') ?>">
                <i class="fas fa-th-large"></i> Dashboard
            </a>

            <a href="<?= base_url('admin/mobil') ?>">
                <i class="fas fa-car"></i> Data Mobil
            </a>

            <a href="<?= base_url('admin/user') ?>" class="active">
                <i class="fas fa-user"></i> Kelola User
            </a>
        </div>
    </div>

    <div class="user">
        <?= session()->get('nama') ?>
        <br><small>Admin</small>
        <a href="<?= base_url('logout') ?>" class="logout">
            <i class="fas fa-sign-out-alt"></i>
        </a>
    </div>
</div>

<div class="content">

    <div class="header">
        <h1>Kelola User</h1>
        <div class="btn" onclick="openModal()">+ Tambah User</div>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Nama</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; foreach($users as $u): ?>
        <tr class="<?= ($u['status'] == 'nonaktif') ? 'nonaktif-row' : '' ?>">
            <td><?= $no++ ?></td>
            <td><?= $u['username'] ?></td>
            <td><?= $u['nama'] ?></td>
            <td>
                <span class="badge <?= ($u['status'] == 'nonaktif') ? 'nonaktif-badge' : $u['role'] ?>">
                    <?= $u['role'] ?>
                </span>
            </td>
            <td class="aksi">
               <?php if($u['status'] == 'nonaktif'): ?>
    <a href="<?= base_url('admin/user/aktif/'.$u['id']) ?>" 
       onclick="return confirm('Aktifkan kembali user ini?')">
        <i class="fas fa-user-check" style="color:green;"></i>
    </a>
                <?php elseif(session()->get('id') != $u['id']): ?>
                    <a href="<?= base_url('admin/user/nonaktif/'.$u['id']) ?>" 
                       onclick="return confirm('Yakin ingin menonaktifkan user ini?')">
                        <i class="fas fa-user-slash" style="color:red;"></i>
                    </a>
                <?php else: ?>
                    <i class="fas fa-lock" title="Tidak bisa nonaktifkan akun sendiri"></i>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

</div>

<!-- MODAL -->
<div class="modal" id="modal">
    <div class="modal-content">
        <h3>Tambah User</h3>

        <form action="<?= base_url('admin/user/simpan') ?>" method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="text" name="nama" placeholder="Nama" required>
            <input type="password" name="password" placeholder="Password" required>

            <select name="role">
                <option value="admin">Admin</option>
                <option value="kasir">Kasir</option>
                <option value="owner">Owner</option>
            </select>

            <button class="btn">Simpan</button>
        </form>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('modal').style.display = 'block';
}
</script>

</body>
</html>