<?php
require_once "../config/database.php";
require_once "../response.php";

$nama_hewan    = $_POST['nama_hewan'] ?? '';
$jenis_hewan   = $_POST['jenis_hewan'] ?? '';
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
$umur          = $_POST['umur'] ?? '';
$pemilik       = $_POST['pemilik'] ?? '';
$tanggal_masuk = $_POST['tanggal_masuk'] ?? date('Y-m-d');
$status_hewan  = $_POST['status_hewan'] ?? 'Aktif';

if (
    empty($nama_hewan) ||
    empty($jenis_hewan) ||
    empty($jenis_kelamin) ||
    empty($umur) ||
    empty($pemilik)
) {
    response(false, "Data hewan tidak lengkap");
    exit;
}

$query = "INSERT INTO hewan 
(nama_hewan, jenis_hewan, jenis_kelamin, umur, pemilik, tanggal_masuk, status_hewan)
VALUES (?,?,?,?,?,?,?)";

$stmt = $conn->prepare($query);

if (!$stmt) {
    response(false, "Prepare gagal: " . $conn->error);
    exit;
}

$stmt->bind_param(
    "sssisss",
    $nama_hewan,
    $jenis_hewan,
    $jenis_kelamin,
    $umur,
    $pemilik,
    $tanggal_masuk,
    $status_hewan
);

if ($stmt->execute()) {
    response(true, "Data hewan berhasil ditambahkan");
} else {
    response(false, "Gagal menambahkan data hewan");
}

$stmt->close();
$conn->close();
