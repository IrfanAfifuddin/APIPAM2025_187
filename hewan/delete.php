<?php
require_once "../config/database.php";
require_once "../response.php";

$id_hewan = $_POST['id_hewan'] ?? '';

if (empty($id_hewan)) {
    response(false, "ID hewan tidak ditemukan");
    exit;
}

$query = "DELETE FROM hewan WHERE id_hewan = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_hewan);

if ($stmt->execute()) {
    response(true, "Data hewan berhasil dihapus");
} else {
    response(false, "Gagal menghapus data hewan");
}

$stmt->close();
$conn->close();
