<?php
require 'koneksi.php';
requireLogin();
$periode = escape($_GET['periode'] ?? 'Mei-2026');
if (isset($_GET['periode']) && $_GET['periode'] === '') {
    $periode = 'Mei-2026';
}
$periodes = [];
$resP = $conn->query('SELECT DISTINCT periode FROM penggajian ORDER BY tanggal DESC');
while ($row = $resP->fetch_assoc()) {
    $periodes[] = $row['periode'];
}

$stmt = $conn->prepare('SELECT p.*, k.nik, k.nama FROM penggajian p JOIN karyawan k ON p.karyawan_id = k.id WHERE p.periode = ? ORDER BY p.tanggal');
$stmt->bind_param('s', $periode);
$stmt->execute();
$result = $stmt->get_result();
$total = 0;

if (isset($_GET['export']) && $_GET['export'] === '1') {
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename=laporan_gaji_bulanan_' . str_replace(' ', '_', $periode) . '.xls');
    echo "NIK\tNama\tPeriode\tTanggal\tGaji Pokok\tTunjangan\tGaji Bersih\n";
    while ($row = $result->fetch_assoc()) {
        echo "{$row['nik']}\t{$row['nama']}\t{$row['periode']}\t{$row['tanggal']}\t{$row['gaji_pokok']}\t{$row['tunjangan']}\t{$row['gaji_bersih']}\n";
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Gaji Bulanan - PT MANU</title>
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
        <h2>Laporan Gaji Bulanan</h2>
        <form method="get" action="">
            <label>Pilih Periode</label>
            <select name="periode" onchange="this.form.submit()">
                <?php foreach ($periodes as $p): ?>
                    <option value="<?= htmlspecialchars($p) ?>" <?= $p === $periode ? 'selected' : '' ?>><?= htmlspecialchars($p) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
        <div class="search-row">
            <button class="btn" onclick="window.print()">Cetak</button>
            <a class="btn" href="laporan_bulanan.php?periode=<?= urlencode($periode) ?>&export=1">Export Excel</a>
        </div>
        <table>
            <thead>
                <tr><th>NIK</th><th>Nama</th><th>Tanggal</th><th>Gaji Pokok</th><th>Tunjangan</th><th>Gaji Bersih</th></tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): $total += intval($row['gaji_bersih']); ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nik']) ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['tanggal']) ?></td>
                        <td><?= formatRp($row['gaji_pokok']) ?></td>
                        <td><?= formatRp($row['tunjangan']) ?></td>
                        <td><?= formatRp($row['gaji_bersih']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5">Total Gaji Bersih</th>
                    <th><?= formatRp($total) ?></th>
                </tr>
            </tfoot>
        </table>
    </section>
</main>
</body>
</html>