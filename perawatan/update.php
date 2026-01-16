<?php
require_once "../config/database.php";
require_once "../response.php";

$perawatan_id       = $_POST['perawatan_id'] ?? '';
$id_hewan           = $_POST['id_hewan'] ?? '';
$dokter_id          = $_POST['dokter_id'] ?? '';
$tanggal_perawatan  = $_POST['tanggal_perawatan'] ?? '';
$keterangan         = $_POST['keterangan'] ?? '';
$jenis_perawatan    = $_POST['jenis_perawatan'] ?? '';

if (
    empty($perawatan_id) ||
    empty($id_hewan) ||
    empty($dokter_id) ||
    empty($tanggal_perawatan) ||
    empty($keterangan) ||
    empty($jenis_perawatan)
) {
    response(false, "Data update tidak lengkap");
    exit;
}

$query = "
    UPDATE perawatan SET
        id_hewan = ?,
        dokter_id = ?,
        tanggal_perawatan = ?,
        keterangan = ?,
        jenis_perawatan = ?
    WHERE perawatan_id = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param(
    "iisssi",
    $id_hewan,
    $dokter_id,
    $tanggal_perawatan,
    $keterangan,
    $jenis_perawatan,
    $perawatan_id
);

$stmt->execute();

response(true, "Perawatan berhasil diupdate");
