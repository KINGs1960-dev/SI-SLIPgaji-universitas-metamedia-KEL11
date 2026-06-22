<?php
require 'koneksi.php';
requireLogin();
$result = $conn->query('SELECT p.*, k.nik, k.nama FROM penggajian p JOIN karyawan k ON p.karyawan_id = k.id ORDER BY p.gaji_bersih DESC LIMIT 10');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Gaji Tertinggi - PT MANU</title>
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
    <section class="card">
        <h2>Laporan Gaji Tertinggi</h2>
        <div class="search-row">
            <button class="btn" onclick="window.print()">Cetak</button>
        </div>
        <table>
            <thead>
                <tr><th>No</th><th>NIK</th><th>Nama</th><th>Periode</th><th>Gaji Bersih</th></tr>
            </thead>
            <tbody>
                <?php $number = 1; while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $number++ ?></td>
                        <td><?= htmlspecialchars($row['nik']) ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['periode']) ?></td>
                        <td><?= formatRp($row['gaji_bersih']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </section>
</main>
</body>
</html>