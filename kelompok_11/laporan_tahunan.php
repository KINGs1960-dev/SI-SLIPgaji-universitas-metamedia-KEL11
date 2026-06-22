<?php
require 'koneksi.php';
requireLogin();
$tahun = intval($_GET['tahun'] ?? date('Y'));
$years = [];
$resY = $conn->query('SELECT DISTINCT YEAR(tanggal) AS tahun FROM penggajian ORDER BY tahun DESC');
while ($row = $resY->fetch_assoc()) {
    $years[] = intval($row['tahun']);
}
if (empty($years)) {
    $years[] = $tahun;
}

$stmt = $conn->prepare('SELECT p.*, k.nik, k.nama FROM penggajian p JOIN karyawan k ON p.karyawan_id = k.id WHERE YEAR(p.tanggal) = ? ORDER BY p.tanggal');
$stmt->bind_param('i', $tahun);
$stmt->execute();
$result = $stmt->get_result();
$total = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Gaji Tahunan - PT MANU</title>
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
        <h2>Laporan Gaji Tahunan</h2>
        <form method="get" action="">
            <label>Pilih Tahun</label>
            <select name="tahun" onchange="this.form.submit()">
                <?php foreach ($years as $year): ?>
                    <option value="<?= $year ?>" <?= $year === $tahun ? 'selected' : '' ?>><?= $year ?></option>
                <?php endforeach; ?>
            </select>
        </form>
        <div class="search-row">
            <button class="btn" onclick="window.print()">Cetak</button>
        </div>
        <table>
            <thead>
                <tr><th>NIK</th><th>Nama</th><th>Periode</th><th>Tanggal</th><th>Gaji Bersih</th></tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): $total += intval($row['gaji_bersih']); ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nik']) ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['periode']) ?></td>
                        <td><?= htmlspecialchars($row['tanggal']) ?></td>
                        <td><?= formatRp($row['gaji_bersih']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4">Total Gaji Bersih Tahun <?= $tahun ?></th>
                    <th><?= formatRp($total) ?></th>
                </tr>
            </tfoot>
        </table>
    </section>
</main>
</body>
</html>