<?php
require_once "../config/database.php";
require_once "../response.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    response(false, "Username dan password tidak boleh kosong");
}

/* CEK USERNAME */
$cek = $conn->prepare("SELECT id_admin FROM admin WHERE username = ?");
$cek->bind_param("s", $username);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    response(false, "Username sudah terdaftar");
}

/* HASH PASSWORD */
$hash = password_hash($password, PASSWORD_DEFAULT);

/* INSERT */
$stmt = $conn->prepare(
    "INSERT INTO admin (username, password) VALUES (?,?)"
);
$stmt->bind_param("ss", $username, $hash);

if ($stmt->execute()) {
    response(true, "Registrasi berhasil");
} else {
    response(false, "Registrasi gagal");
}

$stmt->close();
$conn->close();
