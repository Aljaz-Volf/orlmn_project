<?php
require 'db.php';

$stmt = $pdo->prepare("SELECT id, name FROM players WHERE team_id = ?");
$stmt->execute([$_GET['team_id']]);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
