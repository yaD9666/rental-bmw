<!DOCTYPE html>
<html>
<head>
    <title>Activity Log</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI'; }

        body {
            display:flex;
            background:#eaeaea;
            overflow-x: hidden;
        }

        /* 🔥 FIX SIDEBAR STICKY */
        .sidebar {
            width:250px;
            height:100vh;
            background:#0b3553;
            color:white;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
            position: fixed;
            left: 0;
            top: 0;
        }

        .logo {
            padding:20px;
            font-size:26px;
            font-weight:bold;
            border-bottom:1px solid rgba(255,255,255,0.2);
        }

        .menu { padding:20px; }

        .menu a {
            display:flex;
            align-items:center;
            padding:12px;
            margin-bottom:10px;
            color:white;
            text-decoration:none;
            border-radius:8px;
        }

        .menu a:hover { background:#145a8d; }
        .menu a.active { background:#1c6ea4; }

        .menu i { margin-right:10px; }

        .user {
            padding:20px;
            border-top:1px solid rgba(255,255,255,0.2);
        }

        .logout {
            color:red;
            float:right;
        }

        /* 🔥 FIX CONTENT SCROLL AREA */
        .content {
            flex:1;
            padding:30px;
            margin-left: 250px;
            min-height: 100vh;
        }

        h1 { margin-bottom:20px; }

        table {
            width:100%;
            background:white;
            border-radius:10px;
            overflow:hidden;
        }

        th, td {
            padding:15px;
            text-align:left;
        }

        th { background:#f1f1f1; }

        tr:nth-child(even) { background:#fafafa; }

        .badge {
            background:#cfe3df;
            padding:5px 10px;
            border-radius:20px;
        }

        .empty {
            text-align:center;
            padding:20px;
            color:#888;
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

            <a href="<?= base_url('owner/activity_log') ?>" class="active">
                <i class="fas fa-file-alt"></i> Activity Log
            </a>

            <a href="<?= base_url('owner/laporan') ?>">
                <i class="fas fa-chart-pie"></i> Laporan
            </a>
        </div>
    </div>

    <div class="user">
        <?= session()->get('nama') ?><br>
        <small>Owner</small>
        <a href="<?= base_url('logout') ?>" class="logout">⎋</a>
    </div>
</div>

<div class="content">
    <h1>Activity Log</h1>

    <table>
        <tr>
            <th>WAKTU</th>
            <th>NAMA</th>
            <th>ROLE</th>
            <th>AKTIVITAS</th>
        </tr>

        <?php 
        $filteredLog = [];
        if (!empty($log)) {
            foreach ($log as $l) {
                if ($l['role'] == 'kasir' || $l['role'] == 'admin') {
                    $filteredLog[] = $l;
                }
            }
        }
        ?>

        <?php if (!empty($filteredLog)): ?>
            <?php foreach ($filteredLog as $l): ?>
            <tr>
                <td><?= date('d/m/Y H:i:s', strtotime($l['created_at'])) ?></td>
                <td><?= $l['nama'] ?></td>
                <td><span class="badge"><?= $l['role'] ?></span></td>
                <td><?= $l['activity'] ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="empty">Belum ada aktivitas</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>