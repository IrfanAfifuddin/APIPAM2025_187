<?php
require_once "../config/database.php";
require_once "../response.php";

$id_hewan      = $_POST['id_hewan'] ?? '';
$nama_hewan    = $_POST['nama_hewan'] ?? '';
$jenis_hewan   = $_POST['jenis_hewan'] ?? '';
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
$umur          = $_POST['umur'] ?? '';
$pemilik       = $_POST['pemilik'] ?? '';
$tanggal_masuk = $_POST['tanggal_masuk'] ?? '';
$status_hewan  = $_POST['status_hewan'] ?? '';

if (
    empty($id_hewan) ||
    empty($nama_hewan) ||
    empty($jenis_hewan) ||
    empty($umur) ||
    empty($pemilik)
) {
    response(false, "Data tidak lengkap");
    exit;
}

$query = "UPDATE hewan SET
    nama_hewan = ?,
    jenis_hewan = ?,
    jenis_kelamin = ?,
    umur = ?,
    pemilik = ?,
    tanggal_masuk = ?,
    status_hewan = ?
WHERE id_hewan = ?";

$stmt = $conn->prepare($query);

if (!$stmt) {
    response(false, "Prepare gagal: " . $conn->error);
    exit;
}

$stmt->bind_param(
    "sssisssi",
    $nama_hewan,
    $jenis_hewan,
    $jenis_kelamin,
    $umur,
    $pemilik,
    $tanggal_masuk,
    $status_hewan,
    $id_hewan
);

if ($stmt->execute()) {
    response(true, "Data hewan berhasil diperbarui");
} else {
    response(false, "Gagal memperbarui data hewan");
}

$stmt->close();
$conn->close();
