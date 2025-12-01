<?php

$pdo = new PDO('mysql:host=127.0.0.1;dbname=app_new', 'root', '');

// Set SP to active (status = 1)
$stmt = $pdo->prepare("UPDATE jenis_biayas SET status = 1 WHERE kode = 'SP'");
$stmt->execute();

// Check result
$stmt = $pdo->prepare("SELECT nama, status FROM jenis_biayas WHERE kode = 'SP'");
$stmt->execute();
$result = $stmt->fetch();

echo "SP Status updated to: " . $result['status'] . " (1=aktif, 0=non-aktif)\n";

// Show all active jenis biaya
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM jenis_biayas WHERE status = 1");
$stmt->execute();
$total = $stmt->fetch();

echo "Total active jenis biaya: " . $total['total'] . "\n";
