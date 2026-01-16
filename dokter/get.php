<?php
require_once "../config/database.php";
require_once "../response.php";

$query = "SELECT dokter_id, nama_dokter FROM dokter ORDER BY nama_dokter ASC";
$result = $conn->query($query);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

response(true, "Data dokter berhasil diambil", $data);
