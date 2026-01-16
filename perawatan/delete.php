<?php
require_once "../config/database.php";
require_once "../response.php";

$perawatan_id = $_POST['perawatan_id'] ?? '';

if (empty($perawatan_id)) {
    response(false, "ID perawatan tidak ditemukan");
    exit;
}

$query = "DELETE FROM perawatan WHERE perawatan_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $perawatan_id);
$stmt->execute();

response(true, "Perawatan berhasil dihapus");
