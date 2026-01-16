<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_hewan";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    response(false, "Koneksi database gagal");
}
