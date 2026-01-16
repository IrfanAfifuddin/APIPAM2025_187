<?php
require_once "../config/database.php";
require_once "../response.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    response(false, "Username dan password tidak boleh kosong");
}

/* CARI USER */
$stmt = $conn->prepare(
    "SELECT id_admin, username, password 
        FROM admin 
        WHERE username = ?"
);
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    response(false, "Username atau password salah");
}

$user = $result->fetch_assoc();

/* VERIFIKASI PASSWORD */
if (!password_verify($password, $user['password'])) {
    response(false, "Username atau password salah");
}

/* LOGIN SUKSES */
response(true, "Login berhasil", [
    "id_admin" => $user['id_admin'],
    "username" => $user['username']
]);

$stmt->close();
$conn->close();
