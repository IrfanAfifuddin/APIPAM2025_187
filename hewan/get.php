<?php
require_once "../config/database.php";
require_once "../response.php";

$search = $_GET['search'] ?? '';

if (!empty($search)) {
    // SEARCH
    $query = "SELECT * FROM hewan
                WHERE nama_hewan LIKE ?
                OR jenis_hewan LIKE ?
                ORDER BY id_hewan DESC";
    $stmt = $conn->prepare($query);

    $like = "%$search%";
    $stmt->bind_param("ss", $like, $like);
} else {
    // LIST ALL
    $query = "SELECT * FROM hewan ORDER BY id_hewan DESC";
    $stmt = $conn->prepare($query);
}

$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

$stmt->close();
$conn->close();

/* RESPONSE JSON */
response(true, "Data hewan berhasil diambil", $data);
