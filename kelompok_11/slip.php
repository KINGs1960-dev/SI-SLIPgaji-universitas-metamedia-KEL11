<?php
require 'koneksi.php';
requireLogin();
$id = intval($_GET['id'] ?? 0);
$data = null;
if ($id > 0) {
    $pk = $penggajian_pk ?: 'id';
    $pkField = "p.`$pk`";
    $sql = "SELECT p.*, k.nik, k.nama, k.pendidikan, k.jk, k.alamat FROM penggajian p JOIN karyawan k ON p.karyawan_id = k.id WHERE $pkField = $id";
    $res = $conn->query($sql);
    $data = $res ? $res->fetch_assoc() : null;
}
if (!$data) {
    redirect('penggajian.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - <?= htmlspecialchars($data['nama']) ?></title>
    <link rel="stylesheet" href="style.css">
    <style>.print-area { max-width: 700px; margin: 0 auto; } .print-only { display: none; } @media print { .no-print { display: none; } .print-only { display: block; } }</style>
</head>
<body>
<header class="topbar">
    <div class="brand">PT MANU Payroll</div>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="penggajian.php">Kembali</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>
<main class="container print-area">
    <section class="card">
        <h2>LAPORAN GAJI KARYAWAN</h2>
        <p>Periode: <?= htmlspecialchars($data['periode']) ?></p>
        <table>
            <tr><th>NIK</th><td><?= htmlspecialchars($data['nik']) ?></td></tr>
            <tr><th>Nama</th><td><?= htmlspecialchars($data['nama']) ?></td></tr>
            <tr><th>Pendidikan</th><td><?= htmlspecialchars($data['pendidikan']) ?></td></tr>
            <tr><th>Jenis Kelamin</th><td><?= genderLabel($data['jk']) ?></td></tr>
            <tr><th>Alamat</th><td><?= htmlspecialchars($data['alamat']) ?></td></tr>
            <tr><th>Gaji Pokok</th><td><?= formatRp($data['gaji_pokok']) ?></td></tr>
            <tr><th>Tunjangan Keluarga</th><td><?= formatRp($data['tunjangan']) ?></td></tr>
            <tr><th>Gaji Bersih</th><td><?= formatRp($data['gaji_bersih']) ?></td></tr>
            <tr><th>Tanggal</th><td><?= htmlspecialchars($data['tanggal']) ?></td></tr>
        </table>
        <div class="no-print" style="margin-top:20px;">
            <button onclick="window.print()">Cetak Slip</button>
            <a class="btn" href="penggajian.php">Kembali</a>
        </div>
        <div class="print-only" style="margin-top:20px; font-size:0.9rem;">Padang, <?= date('d/m/Y') ?> <br> Manager HRD <br><br> (<?= htmlspecialchars($_SESSION['user']['nama']) ?>)</div>
    </section>
</main>
</body>
</html>