<?php
require 'koneksi.php';
requireLogin();

// Safe query helpers: handle possible false returns from ->query()
$karyawanCount = 0;
$penggajianCount = 0;
$totalGaji = 0;
$lastPayroll = false;

$res = $conn->query('SELECT COUNT(*) AS total FROM karyawan');
if ($res) { $karyawanCount = (int) $res->fetch_assoc()['total']; }

$res = $conn->query('SELECT COUNT(*) AS total FROM penggajian');
if ($res) { $penggajianCount = (int) $res->fetch_assoc()['total']; }

$res = $conn->query('SELECT COALESCE(SUM(gaji_bersih),0) AS total FROM penggajian');
if ($res) { $totalGaji = (int) $res->fetch_assoc()['total']; }

// Build safe payroll list query using detected primary key
$pk = $penggajian_pk ?: 'id';
$selectPk = "p.`$pk` AS id";
$sql = "SELECT $selectPk, k.nik, k.nama, p.periode, p.gaji_bersih FROM penggajian p JOIN karyawan k ON p.karyawan_id = k.id ORDER BY p.tanggal DESC LIMIT 5";
$lastPayroll = $conn->query($sql);
if ($lastPayroll === false) {
    $lastPayroll = null;
    $dbError = $conn->error ?: 'Unknown database error';
} else {
    $dbError = null;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Payroll PT MANU</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">PT MANU Payroll</div>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="karyawan.php">Karyawan</a>
        <a href="penggajian.php">Penggajian</a>
        <a href="laporan_bulanan.php">Laporan Bulanan</a>
        <a href="laporan_tahunan.php">Laporan Tahunan</a>
        <a href="laporan_tertinggi.php">Tertinggi</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>
<main class="container">
    <section class="hero">
        <h1>Selamat datang, <?= htmlspecialchars($_SESSION['user']['nama']) ?></h1>
        <p>Sistem informasi penggajian PT MANU untuk menghitung dan mencetak laporan gaji secara otomatis.</p>
    </section>
    <section class="grid cards">
        <article class="card small-card">
            <h3>Data Karyawan</h3>
            <p><?= $karyawanCount ?></p>
        </article>
        <article class="card small-card">
            <h3>Transaksi Penggajian</h3>
            <p><?= $penggajianCount ?></p>
        </article>
        <article class="card small-card">
            <h3>Total Gaji Bersih</h3>
            <p><?= formatRp($totalGaji) ?></p>
        </article>
    </section>
    <section class="card">
        <h2>Slip Gaji Terakhir</h2>
        <table>
            <thead>
                <tr><th>NIK</th><th>Nama</th><th>Periode</th><th>Gaji Bersih</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php if ($lastPayroll === null): ?>
                <tr>
                    <td colspan="5">Terjadi kesalahan database: <?= htmlspecialchars($dbError) ?></td>
                </tr>
            <?php else: ?>
                <?php while ($row = $lastPayroll->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nik']) ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['periode']) ?></td>
                        <td><?= formatRp($row['gaji_bersih']) ?></td>
                        <td><a class="btn" href="slip.php?id=<?= $row['id'] ?>">Cetak</a></td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </section>
</main>
</body>
</html>