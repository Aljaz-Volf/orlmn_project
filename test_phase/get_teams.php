<?php
require 'db.php';

$stmt = $pdo->prepare("SELECT id, name FROM teams WHERE liga = ?");
$stmt->execute([$_GET['liga']]);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>