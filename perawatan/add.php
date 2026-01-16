<?php
require_once "../config/database.php";
require_once "../response.php";

$id_hewan   = $_POST['id_hewan'] ?? '';
$dokter_id  = $_POST['dokter_id'] ?? '';
$tanggal    = $_POST['tanggal'] ?? '';
$keterangan = $_POST['keterangan'] ?? '';
$jenis      = $_POST['jenis_perawatan'] ?? '';

// ================= VALIDASI =================
if (!is_numeric($id_hewan) || $id_hewan <= 0) {
    response(false, "Hewan wajib dipilih");
    exit;
}

if (!is_numeric($dokter_id) || $dokter_id <= 0) {
    response(false, "Dokter wajib dipilih");
    exit;
}

if (empty($tanggal)) {
    response(false, "Tanggal wajib diisi");
    exit;
}

if (empty($keterangan)) {
    response(false, "Keterangan wajib diisi");
    exit;
}

if (empty($jenis)) {
    response(false, "Jenis perawatan wajib diisi");
    exit;
}

// ================= INSERT =================
$query = "INSERT INTO perawatan
(jenis_perawatan, tanggal_perawatan, keterangan, id_hewan, dokter_id)
VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($query);
$stmt->bind_param(
    "sssii",
    $jenis,
    $tanggal,
    $keterangan,
    $id_hewan,
    $dokter_id
);

$stmt->execute();
response(true, "Perawatan berhasil ditambahkan");
