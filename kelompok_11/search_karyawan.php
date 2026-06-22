<?php
require 'koneksi.php';
header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$q = trim($_GET['q'] ?? '');
if (strlen($q) < 2) {
    echo json_encode([]);
    exit;
}

$q = escape($q);
$hasJabatan = $conn->query("SHOW COLUMNS FROM karyawan LIKE 'jabatan'")->num_rows > 0;
$hasStatus = $conn->query("SHOW COLUMNS FROM karyawan LIKE 'status_keluarga'")->num_rows > 0;
$fields = ['k.id', 'k.nik', 'k.nama', 'k.pendidikan', 'k.jk', 'g.nilai AS gaji_pokok'];
if ($hasJabatan) {
    $fields[] = 'k.jabatan';
}
if ($hasStatus) {
    $fields[] = 'k.status_keluarga';
}
$select = implode(', ', $fields);
$sql = "SELECT $select FROM karyawan k LEFT JOIN gaji_pokok g ON k.pendidikan = g.pendidikan WHERE k.nik LIKE '%$q%' OR k.nama LIKE '%$q%' ORDER BY k.nama LIMIT 10";
$result = $conn->query($sql);
$data = [];
while ($row = $result->fetch_assoc()) {
    $row['jk_label'] = $row['jk'] === 'LK' ? 'Laki-laki' : 'Perempuan';
    $row['jabatan'] = $row['jabatan'] ?? 'N/A';
    $row['status_keluarga'] = $row['status_keluarga'] ?? 'N/A';
    $row['gaji_pokok'] = intval($row['gaji_pokok']);
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
