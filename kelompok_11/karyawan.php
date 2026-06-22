<?php
require 'koneksi.php';
requireLogin();
$message = ''; 
$nik = $nama = $pendidikan = $jabatan = $status_keluarga = $jk = $alamat = '';
$editId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $editId = intval($_POST['id'] ?? 0);
    $nik = escape($_POST['nik'] ?? '');
    $nama = escape($_POST['nama'] ?? '');
    $jabatan = escape($_POST['jabatan'] ?? '');
    $status_keluarga = escape($_POST['status_keluarga'] ?? '');
    $pendidikan = escape($_POST['pendidikan'] ?? '');
    $jk = escape($_POST['jk'] ?? 'LK');
    $alamat = escape($_POST['alamat'] ?? '');

    if ($editId > 0) {
        $conn->query("UPDATE karyawan SET nik='$nik', nama='$nama', jabatan='$jabatan', status_keluarga='$status_keluarga', pendidikan='$pendidikan', jk='$jk', alamat='$alamat' WHERE id=$editId");
        $message = 'Data karyawan berhasil diperbarui.';
    } else {
        $conn->query("INSERT INTO karyawan (nik, nama, jabatan, status_keluarga, pendidikan, jk, alamat) VALUES ('$nik','$nama','$jabatan','$status_keluarga','$pendidikan','$jk','$alamat')");
        $message = 'Data karyawan berhasil ditambahkan.';
    }
    redirect('karyawan.php');
}

if (isset($_GET['aksi']) && $_GET['aksi'] === 'edit' && isset($_GET['id'])) {
    $editId = intval($_GET['id']);
    $row = $conn->query("SELECT * FROM karyawan WHERE id=$editId")->fetch_assoc();
    if ($row) {
        $nik = $row['nik'];
        $nama = $row['nama'];
        $jabatan = $row['jabatan'];
        $status_keluarga = $row['status_keluarga'];
        $pendidikan = $row['pendidikan'];
        $jk = $row['jk'];
        $alamat = $row['alamat'];
    }
}

if (isset($_GET['aksi']) && $_GET['aksi'] === 'hapus' && isset($_GET['id'])) {
    $hapusId = intval($_GET['id']);
    $conn->query("DELETE FROM karyawan WHERE id=$hapusId");
    redirect('karyawan.php');
}

$result = $conn->query("SELECT * FROM karyawan ORDER BY nama");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Karyawan - Payroll PT MANU</title>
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
        <h2>Data Karyawan</h2>
        <?php if ($message): ?>
            <div class="alert"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form method="post" action="">
            <input type="hidden" name="id" value="<?= $editId ?: '' ?>">
            <label>NIK</label>
            <input type="text" name="nik" required value="<?= htmlspecialchars($nik) ?>">
            <label>Nama</label>
            <input type="text" name="nama" required value="<?= htmlspecialchars($nama) ?>">
            <label>Jabatan</label>
            <input type="text" name="jabatan" value="<?= htmlspecialchars($jabatan) ?>">
            <label>Status Keluarga</label>
            <select name="status_keluarga">
                <?php foreach (['Belum Kawin', 'Menikah', 'Cerai'] as $val): ?>
                    <option value="<?= $val ?>" <?= $status_keluarga === $val ? 'selected' : '' ?>><?= $val ?></option>
                <?php endforeach; ?>
            </select>
            <label>Pendidikan</label>
            <select name="pendidikan" required>
                <?php foreach (['SLTP', 'SLTA', 'S1'] as $val): ?>
                    <option value="<?= $val ?>" <?= $pendidikan === $val ? 'selected' : '' ?>><?= $val ?></option>
                <?php endforeach; ?>
            </select>
            <label>Jenis Kelamin</label>
            <select name="jk">
                <option value="LK" <?= $jk === 'LK' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="PR" <?= $jk === 'PR' ? 'selected' : '' ?>>Perempuan</option>
            </select>
            <label>Alamat</label>
            <input type="text" name="alamat" value="<?= htmlspecialchars($alamat) ?>">
            <button type="submit"><?= $editId ? 'Perbarui' : 'Tambah' ?> Karyawan</button>
        </form>
    </section>
    <section class="card">
        <h2>Daftar Karyawan</h2>
        <table id="karyawanTable">
            <thead>
                <tr><th>NIK</th><th>Nama</th><th>Jabatan</th><th>Status Keluarga</th><th>Pendidikan</th><th>Jenis Kelamin</th><th>Alamat</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nik']) ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['jabatan']) ?></td>
                        <td><?= htmlspecialchars($row['status_keluarga']) ?></td>
                        <td><?= htmlspecialchars($row['pendidikan']) ?></td>
                        <td><?= genderLabel($row['jk']) ?></td>
                        <td><?= htmlspecialchars($row['alamat']) ?></td>
                        <td>
                            <a class="btn" href="karyawan.php?aksi=edit&id=<?= $row['id'] ?>">Edit</a>
                            <a class="btn" href="karyawan.php?aksi=hapus&id=<?= $row['id'] ?>" onclick="return confirm('Hapus data karyawan?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </section>
</main>
<script>
function buildTable(data) {
    var tbody = document.querySelector('#karyawanTable tbody');
    tbody.innerHTML = '';
    if (!data.length) {
        tbody.innerHTML = '<tr><td colspan="8">Data tidak ditemukan.</td></tr>';
        return;
    }
    data.forEach(function(row) {
        var tr = document.createElement('tr');
        tr.innerHTML = '<td>' + row.nik + '</td>' +
            '<td>' + row.nama + '</td>' +
            '<td>' + (row.jabatan || '') + '</td>' +
            '<td>' + (row.status_keluarga || '') + '</td>' +
            '<td>' + row.pendidikan + '</td>' +
            '<td>' + row.jk_label + '</td>' +
            '<td>' + (row.alamat || '') + '</td>' +
            '<td><a class="btn" href="karyawan.php?aksi=edit&id=' + row.id + '">Edit</a> ' +
            '<a class="btn" href="karyawan.php?aksi=hapus&id=' + row.id + '" onclick="return confirm(\'Hapus data karyawan?\')">Hapus</a></td>';
        tbody.appendChild(tr);
    });
}

// Search removed from this page; static table display only.
</script>
</body>
</html>