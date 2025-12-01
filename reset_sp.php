<?php

$pdo = new PDO('mysql:host=127.0.0.1;dbname=app_new', 'root', '');
$stmt = $pdo->prepare("UPDATE jenis_biayas SET status = 0 WHERE kode = 'SP'");
$stmt->execute();

$stmt = $pdo->prepare("SELECT nama, status FROM jenis_biayas WHERE kode = 'SP'");
$stmt->execute();
$result = $stmt->fetch();

echo "SP Status set to: " . $result['status'] . " (0=non-aktif, 1=aktif)\n";
