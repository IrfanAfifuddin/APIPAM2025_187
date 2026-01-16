<?php
require_once "../config/database.php";
require_once "../response.php";

$id_perawatan = $_GET['perawatan_id'] ?? '';`

if (empty($id_perawatan)) {
    response(false, "ID perawatan tidak ditemukan");
    exit;
}

$query = "SELECT * FROM perawatan WHERE perawatan_id = ?";
$stmt = $conn->prepare($query);

if (!$stmt) {
    response(false, "Query gagal disiapkan");
    exit;
}

$stmt->bind_param("i", $id_perawatan);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();
    response(true, "Detail perawatan ditemukan", $data);
} else {
    response(false, "Data perawatan tidak ditemukan");
}

$stmt->close();
$conn->close();
