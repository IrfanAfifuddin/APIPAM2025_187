<?php
require_once "../config/database.php";
require_once "../response.php";

$id_hewan = $_GET['id_hewan'] ?? '';

if (!empty($id_hewan)) {
    $query = "
        SELECT 
            p.perawatan_id,
            p.jenis_perawatan,
            p.tanggal_perawatan,
            p.keterangan,
            p.id_hewan,
            p.dokter_id,
            h.nama_hewan,
            d.nama_dokter
        FROM perawatan p
        JOIN hewan h ON p.id_hewan = h.id_hewan
        LEFT JOIN dokter d ON p.dokter_id = d.dokter_id
        WHERE p.id_hewan = ?
        ORDER BY p.perawatan_id DESC
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_hewan);
} else {
    $query = "
        SELECT 
            p.perawatan_id,
            p.jenis_perawatan,
            p.tanggal_perawatan,
            p.keterangan,
            p.id_hewan,
            p.dokter_id,
            h.nama_hewan,
            d.nama_dokter
        FROM perawatan p
        JOIN hewan h ON p.id_hewan = h.id_hewan
        LEFT JOIN dokter d ON p.dokter_id = d.dokter_id
        ORDER BY p.perawatan_id DESC
    ";
    $stmt = $conn->prepare($query);
}

$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

response(true, "Data perawatan berhasil diambil", $data);
