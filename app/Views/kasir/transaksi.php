<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Kasir</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }

        body {
            display: flex;
            background: #f4f7fb;
            overflow: hidden; /* 🔥 biar scroll hanya di content */
        }

        /* SIDEBAR (TIDAK DIUBAH) */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #0b3553;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;

            position: fixed;   /* 🔥 bikin sidebar diam */
            top: 0;
            left: 0;
        }

        .logo {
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
            color: red;
            float: right;
        }

        /* CONTENT */
        .content {
            flex: 1;
            padding: 30px;

            margin-left: 250px;   /* 🔥 geser karena sidebar fixed */
            height: 100vh;        /* 🔥 full tinggi layar */
            overflow-y: auto;     /* 🔥 scroll hanya di kanan */
        }

        h1 {
            margin-bottom: 20px;
            font-weight: 600;
        }

        h2 {
            margin: 30px 0 15px;
            font-weight: 600;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .btn {
            background: linear-gradient(135deg, #1c6ea4, #144d73);
            color: white;
            padding: 10px 18px;
            border-radius: 10px;
            text-decoration: none;
            float: right;
            border: none;
            cursor: pointer;
            transition: 0.25s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8fafc;
            font-weight: 600;
            color: #334155;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        tr:hover {
            background: #f9fbff;
        }

        .img-preview {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .btn-kembali {
            background: #22c55e;
            color: white;
            padding: 7px 12px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-kembali:hover {
            background: #16a34a;
        }

        .modal {
            display: none;
            position: fixed;
            background: rgba(0,0,0,0.4);
            width: 100%;
            height: 100%;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(6px);
        }

        .modal-content {
            background: white;
            padding: 25px;
            width: 420px;
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            animation: fade 0.3s ease;
        }

        @keyframes fade {
            from {opacity:0; transform:scale(0.9);}
            to {opacity:1; transform:scale(1);}
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        input:focus, textarea:focus {
            border-color: #1c6ea4;
            outline: none;
        }

        .close {
            float: right;
            cursor: pointer;
            font-size: 18px;
        }

        #paginationTransaksi button,
        #paginationRiwayat button {
            padding: 6px 12px;
            border-radius: 8px;
            border: none;
            background: #e2e8f0;
            cursor: pointer;
        }

    </style>
</head>

<body>

<div class="sidebar">
    <div>
        <div class="logo">M3XR</div>

        <div class="menu">
            <a href="<?= base_url('kasir/dashboard') ?>">
                <i class="fas fa-th-large"></i> Dashboard
            </a>

            <a href="<?= base_url('kasir/transaksi') ?>" class="active">
                <i class="fas fa-receipt"></i> Transaksi
            </a>
        </div>
    </div>

    <div class="user">
        <b><?= session()->get('nama') ?></b>
        <small>Kasir</small>
        <a href="<?= base_url('logout') ?>" class="logout">
            <i class="fas fa-sign-out-alt"></i>
        </a>
    </div>
</div>

<div class="content">

    <h1>Data Transaksi</h1>

    <button class="btn" onclick="openModal()">+ Rental Baru</button>

    <br><br>

    <div class="card">
    <table id="tableTransaksi">
        <tr>
            <th>Kode</th>
            <th>Pelanggan</th>
            <th>NIK</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Mobil</th>
            <th>Tanggal mulai-selesai</th>
            <th>Total</th>
            <th>KTP</th>
            <th>SIM</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($transaksi as $t): ?>
        <tr>
            <td><?= $t['kode_transaksi'] ?></td>
            <td><?= $t['nama_pelanggan'] ?></td>
            <td><?= $t['nik'] ?></td>
            <td><?= $t['no_hp'] ?></td>
            <td><?= $t['alamat'] ?></td>
            <td><?= $t['nama_mobil'] ?></td>
            <td><?= $t['tanggal_mulai'] ?> - <?= $t['tanggal_selesai'] ?></td>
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

            <td>
                <?php if ($t['ktp']): ?>
                    <img src="<?= base_url('uploads/ktp/' . $t['ktp']) ?>" class="img-preview">
                <?php endif; ?>
            </td>

            <td>
                <?php if ($t['sim']): ?>
                    <img src="<?= base_url('uploads/sim/' . $t['sim']) ?>" class="img-preview">
                <?php endif; ?>
            </td>

            <td>
                <button onclick="openModalKembali(
                    '<?= $t['tanggal_mulai'] ?>',
                    '<?= $t['tanggal_selesai'] ?>',
                    <?= $t['dp'] ?? 0 ?>,
                    '<?= $t['nama_mobil'] ?>',
                    '<?= $t['nama_pelanggan'] ?>',
                    '<?= $t['nik'] ?>',
                    '<?= $t['no_hp'] ?>',
                    '<?= $t['alamat'] ?>'
                )"
                style="background:green;color:white;padding:6px 10px;border:none;border-radius:6px;">
                    Kembalikan Mobil
                </button>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    </div>

    <div id="paginationTransaksi" style="margin-top:10px;text-align:center;"></div>

    <h2>Riwayat Transaksi</h2>

    <div class="card">
    <table id="tableRiwayat">
        <tr>
            <th>Pelanggan</th>
            <th>NIK</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Mobil</th>
            <th>Total</th>
            <th>Denda Terlambat</th>
            <th>Denda Kerusakan</th>
            <th>Kembalian</th>
            <th>Tanggal</th>
        </tr>

        <?php foreach ($riwayat as $r): ?>
        <tr>
            <td><?= $r['nama_pelanggan'] ?></td>
            <td><?= $r['nik'] ?></td>
            <td><?= $r['no_hp'] ?></td>
            <td><?= $r['alamat'] ?></td>
            <td><?= $r['nama_mobil'] ?></td>
            <td>Rp <?= number_format($r['total_tagihan']) ?></td>
            <td>Rp <?= number_format($r['denda_terlambat']) ?></td>
            <td>Rp <?= number_format($r['denda_kerusakan']) ?></td>
            <td>Rp <?= number_format($r['kembalian']) ?></td>
            <td><?= date('d-m-Y', strtotime($r['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    </div>

    <div id="paginationRiwayat" style="margin-top:10px;text-align:center;"></div>

</div>

<!-- MODAL -->
<div class="modal" id="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3>Tambah Transaksi</h3>

        <form method="post" action="<?= base_url('kasir/transaksi/simpan') ?>" enctype="multipart/form-data">
            
            <input type="text" name="nama_pelanggan" placeholder="Nama Pelanggan" required>

            <input type="text" name="nik" placeholder="NIK" required> <!-- 🔥 -->
            <input type="text" name="no_hp" placeholder="No HP" required>

            <textarea name="alamat" placeholder="Alamat" required></textarea> <!-- 🔥 -->

           <select name="id_mobil">
           <?php foreach ($mobil as $m): ?>
           <?php if ($m['status'] == 'tersedia'): ?>
            <option value="<?= $m['id'] ?>">
                <?= $m['nama_mobil'] ?>
            </option>
             <?php endif; ?>
             <?php endforeach; ?>
           </select>

            <label>Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" required>

            <label>Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" required>

            <input type="number" name="dp" placeholder="DP">

            <label>Upload KTP</label>
            <input type="file" name="ktp" accept="image/*" required>

            <label>Upload SIM</label>
            <input type="file" name="sim" accept="image/*" required>

            <button type="submit" class="btn">Proses Rental</button>
        </form>
    </div>
</div>

<!-- MODAL KEMBALIKAN -->
<div class="modal" id="modalKembali">
    <div class="modal-content">
        <span class="close" onclick="closeModalKembali()">&times;</span>

        <h3 style="text-align:center;">Pengembalian Mobil</h3>

        <br>
<p style="text-align:center;">Mobil</p>
<h3 style="text-align:center;" id="namaMobil">-</h3>

<hr>
        <p style="text-align:center;">Total Tagihan</p>
        <h2 style="text-align:center;" id="totalTagihan">Rp 0</h2>

        <p style="text-align:center; color:green;">Kembalian Deposit</p>
        <h3 style="text-align:center; color:green;" id="kembalian">Rp 0</h3>

        <hr>

        <p style="text-align:center;">Denda Keterlambatan</p>
<h3 style="text-align:center; color:red;" id="denda">Rp 0</h3>

<hr>

<p style="text-align:center;">Denda Kerusakan</p>
<input type="number" id="dendaKerusakan" placeholder="Masukkan denda kerusakan" oninput="hitungUlang()">

<h3 style="text-align:center; color:red;" id="dendaKerusakanView">Rp 0</h3>

        <br>

        <form method="post" action="<?= base_url('kasir/transaksi/selesai') ?>">
    
    <input type="hidden" name="total_tagihan" id="inputTotal">
    <input type="hidden" name="denda_terlambat" id="inputDenda">
    <input type="hidden" name="denda_kerusakan" id="inputKerusakan">
    <input type="hidden" name="kembalian" id="inputKembalian">
    <input type="hidden" name="nama_mobil" id="inputMobil">

    <button type="submit" class="btn" style="width:100%;" onclick="prepareSubmit(); cetakStruk();">
        Selesaikan & Cetak
    </button>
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

<script>
let globalData = {};

function openModalKembali(tanggalMulai, tanggalSelesai, dp, mobil, nama, nik, hp, alamat) {
    document.getElementById('modalKembali').style.display = 'flex';

    let tglMulai = new Date(tanggalMulai);
    let tglSelesai = new Date(tanggalSelesai);
    let today = new Date();

    let durasi = Math.ceil((tglSelesai - tglMulai) / (1000 * 60 * 60 * 24));
    if (durasi <= 0) durasi = 1;

    let hargaPerHari = 3000000;
    let total = durasi * hargaPerHari;

    let telat = Math.floor((today - tglSelesai) / (1000 * 60 * 60 * 24));

    let denda = 0;
    if (telat > 0) {
        denda = telat * hargaPerHari;
    }

    globalData = {
        total: total,
        denda: denda,
        dp: dp,
        mobil: mobil,
        nama: nama,
        nik: nik,
        hp: hp,
        alamat: alamat
    };

    document.getElementById('dendaKerusakan').value = 0;
    document.getElementById('namaMobil').innerText = mobil;
    document.getElementById('inputMobil').value = mobil;

    hitungUlang();
}

function hitungUlang() {
    let dendaKerusakan = parseInt(document.getElementById('dendaKerusakan').value) || 0;

    let total = globalData.total;
    let denda = globalData.denda;
    let dp = globalData.dp;

    // total awal TANPA denda kerusakan
    let totalTagihan = total + denda;

    // total denda (telat + kerusakan)
    let totalDenda = denda + dendaKerusakan;

    // DP dipakai untuk nutup semua denda
    let sisaDP = dp - totalDenda;

    let kembalian = 0;

    if (sisaDP >= 0) {
        // ✅ DP masih cukup → total TIDAK berubah
        kembalian = sisaDP;
    } else {
        // ❗ DP habis → kekurangan masuk ke total
        totalTagihan += Math.abs(sisaDP);
        kembalian = 0;
    }

    document.getElementById('totalTagihan').innerText = "Rp " + totalTagihan.toLocaleString();
    document.getElementById('kembalian').innerText = "Rp " + kembalian.toLocaleString();
    document.getElementById('denda').innerText = "Rp " + denda.toLocaleString();
    document.getElementById('dendaKerusakanView').innerText = "Rp " + dendaKerusakan.toLocaleString();
}
function closeModalKembali() {
    document.getElementById('modalKembali').style.display = 'none';
}

function cetakStruk() {

    let total = document.getElementById('totalTagihan').innerText;
    let denda = document.getElementById('denda').innerText;
    let dendaKerusakan = document.getElementById('dendaKerusakanView').innerText;
    let kembalian = document.getElementById('kembalian').innerText;

    let today = new Date().toLocaleDateString();

    let isi = `
    <html>
    <head>
        <title>Struk Rental</title>
        <style>
            body { font-family: 'Segoe UI'; padding:20px; }
            .row { display:flex; justify-content:space-between; margin:5px 0; }
            .box { background:#f1f1f1; padding:10px; margin-top:10px; border-radius:8px; }
            .green { color:green; }
        </style>
    </head>
    <body>

        <h2>M3XR RENTAL</h2>
        <hr>

        <p><b>Tanggal:</b> ${today}</p>

        <hr>

        <p><b>Data Pelanggan</b></p>
        <div class="box">
            <div>Nama: ${globalData.nama}</div>
            <div>NIK: ${globalData.nik}</div>
            <div>No HP: ${globalData.hp}</div>
            <div>Alamat: ${globalData.alamat}</div>
        </div>

        <p><b>Detail Rental</b></p>
        <div class="box">
            <div>Mobil: ${globalData.mobil}</div>
            <div>Total: ${total}</div>
        </div>

        <p><b>Denda</b></p>
        <div class="box">
            <div>Terlambat: ${denda}</div>
            <div>Kerusakan: ${dendaKerusakan}</div>
        </div>

        <hr>

        <h3>Total Tagihan: ${total}</h3>
        <h3 class="green">Kembalian: ${kembalian}</h3>

    </body>
    </html>
    `;

    let win = window.open('', '', 'width=800,height=600');
    win.document.write(isi);
    win.document.close();
    win.print();
}
</script>

<script>
function prepareSubmit() {
    document.getElementById('inputTotal').value =
        document.getElementById('totalTagihan').innerText.replace(/[^0-9]/g, '');

    document.getElementById('inputDenda').value =
        document.getElementById('denda').innerText.replace(/[^0-9]/g, '');

    document.getElementById('inputKerusakan').value =
        document.getElementById('dendaKerusakanView').innerText.replace(/[^0-9]/g, '');

    document.getElementById('inputKembalian').value =
        document.getElementById('kembalian').innerText.replace(/[^0-9]/g, '');
}
</script>

<script>
function setupPagination(tableId, paginationId, rowsPerPage = 5) {
    const table = document.getElementById(tableId);
    const pagination = document.getElementById(paginationId);

    const rows = Array.from(table.querySelectorAll("tr")).slice(1); // ambil data saja (tanpa header)

    let currentPage = 1;
    const totalRows = rows.length;
    const totalPages = Math.ceil(totalRows / rowsPerPage);

    function showPage(page) {
        currentPage = page;

        // sembunyikan semua dulu
        rows.forEach(row => row.style.display = "none");

        // tampilkan sesuai page
        const start = (page - 1) * rowsPerPage;
        const end = start + rowsPerPage;

        rows.slice(start, end).forEach(row => {
            row.style.display = "";
        });

        renderPagination();
    }

    function renderPagination() {
        pagination.innerHTML = "";

        if (totalPages <= 1) return; // kalau data sedikit, ga usah tampil

        const prev = document.createElement("button");
        prev.innerText = "Prev";
        prev.style.margin = "5px";
        prev.disabled = currentPage === 1;
        prev.onclick = () => showPage(currentPage - 1);

        const next = document.createElement("button");
        next.innerText = "Next";
        next.style.margin = "5px";
        next.disabled = currentPage === totalPages;
        next.onclick = () => showPage(currentPage + 1);

        const info = document.createElement("span");
        info.innerText = ` Halaman ${currentPage} / ${totalPages} `;

        pagination.appendChild(prev);
        pagination.appendChild(info);
        pagination.appendChild(next);
    }

    // handle jika tidak ada data
    if (totalRows === 0) {
        pagination.innerHTML = "<i>Tidak ada data</i>";
        return;
    }

    showPage(1);
}

// jalankan setelah DOM siap
document.addEventListener("DOMContentLoaded", function () {
    setupPagination("tableTransaksi", "paginationTransaksi", 5);
    setupPagination("tableRiwayat", "paginationRiwayat", 5);
});
</script>

</body>
</html>