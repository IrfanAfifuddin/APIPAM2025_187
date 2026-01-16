<?php
require_once "../config/database.php";
require_once "../response.php";

$id_hewan = $_GET['id_hewan'] ?? '';

if (empty($id_hewan)) {
    response(false, "ID hewan tidak ditemukan");
    exit;
}

$query = "SELECT * FROM hewan WHERE id_hewan = ?";
$stmt = $conn->prepare($query);

if (!$stmt) {
    response(false, "Query gagal disiapkan");
    exit;
}

$stmt->bind_param("i", $id_hewan);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();
    response(true, "Detail hewan ditemukan", $data);
} else {
    response(false, "Data hewan tidak ditemukan");
}

$stmt->close();
$conn->close();
