<?php
header('Content-Type: application/json; charset=utf-8');

function response($status, $message = "", $data = null) {
    echo json_encode([
        "status" => $status,
        "message" => $message,
        "data" => $data
    ]);
    exit;
}
