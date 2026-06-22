<?php
session_start();
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db   = 'gajiptmanu';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

function escape($value) {
    global $conn;
    return $conn->real_escape_string(trim($value));
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function isLoggedIn() {
    return isset($_SESSION['user']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

function formatRp($value) {
    return 'Rp ' . number_format($value, 0, ',', '.');
}

function genderLabel($jk) {
    return $jk === 'LK' ? 'Laki-laki' : 'Perempuan';
}

/**
 * Detect primary key column for a table (best-effort).
 * Returns column name or null.
 */
function detect_primary_key($table) {
    global $conn;
    $res = $conn->query("SHOW COLUMNS FROM `$table`");
    if (!$res) return null;
    $cols = [];
    while ($row = $res->fetch_assoc()) {
        $cols[] = $row;
    }
    // Prefer common names
    $names = array_column($cols, 'Field');
    if (in_array('id', $names)) return 'id';
    if (in_array('penggajian_id', $names)) return 'penggajian_id';
    // Fallback: find AUTO_INCREMENT column
    foreach ($cols as $c) {
        if (strpos(strtolower($c['Extra']), 'auto_increment') !== false) return $c['Field'];
    }
    // Fallback: first integer-like column
    foreach ($cols as $c) {
        if (stripos($c['Type'], 'int') !== false) return $c['Field'];
    }
    return null;
}

// Expose detected primary key for penggajian table
$penggajian_pk = detect_primary_key('penggajian');
?>