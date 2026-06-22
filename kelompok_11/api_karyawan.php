<?php
require 'koneksi.php';
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}
$q = escape($_GET['q'] ?? '');
$sql = "SELECT id, nik, nama, pendidikan, jk, alamat FROM karyawan";
if ($q !== '') {
    $sql .= " WHERE nik LIKE '%$q%' OR nama LIKE '%$q%' OR pendidikan LIKE '%$q%' OR alamat LIKE '%$q%'";
}
$sql .= " ORDER BY nama LIMIT 50";
$result = $conn->query($sql);
$data = [];
while ($row = $result->fetch_assoc()) {
    $row['jk_label'] = $row['jk'] === 'LK' ? 'Laki-laki' : 'Perempuan';
    $data[] = $row;
}
header('Content-Type: application/json');
echo json_encode($data);
?>