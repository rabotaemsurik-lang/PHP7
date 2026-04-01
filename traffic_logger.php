<?php

$pdo = require 'db.php';
$ip = $_SERVER['REMOTE_ADDR'];
$url = $_SERVER['REQUEST_URI'];
$status = http_response_code();

if (!$status) {
    $status = 200;
}
$stmt = $pdo->prepare("INSERT INTO requests (ip, url, status) VALUES (:ip, :url, :status)");

$stmt->execute([
    'ip' => $ip,
    'url' => $url,
    'status' => $status
]);