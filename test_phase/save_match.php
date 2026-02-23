<?php
require 'db.php';

$pdo->beginTransaction();

$stmt = $pdo->prepare("
    INSERT INTO matches (league_id, home_team_id, away_team_id, home_goals, away_goals)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->execute([
    $_POST['league_id'],
    $_POST['home_team_id'],
    $_POST['away_team_id'],
    $_POST['home_goals'],
    $_POST['away_goals']
]);

$match_id = $pdo->lastInsertId();

$domaci = json_decode($_POST['domaci_strelci'], true);
$gosti  = json_decode($_POST['gosti_strelci'], true);

foreach ($domaci as $pid) {
    $pdo->prepare("INSERT INTO goals (match_id, player_id, team_id) VALUES (?, ?, ?)")
        ->execute([$match_id, $pid, $_POST['domaca_ekipa']]);
}

foreach ($gosti as $pid) {
    $pdo->prepare("INSERT INTO goals (match_id, player_id, team_id) VALUES (?, ?, ?)")
        ->execute([$match_id, $pid, $_POST['gostujoca_ekipa']]);
}

$pdo->commit();

header("Location: success.php");
