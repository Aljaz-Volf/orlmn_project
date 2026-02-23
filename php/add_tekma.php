<?php
$conn = new mysqli("localhost", "root", "", "test");
if ($conn->connect_error) die("Connection failed");

$homeScorers = array_filter(explode(',', $_POST['home_scorers']));
$awayScorers = array_filter(explode(',', $_POST['away_scorers']));

$homeGoals = count($homeScorers);
$awayGoals = count($awayScorers);

/* INSERT MATCH */
$stmt = $conn->prepare("
    INSERT INTO matches (league_id, home_team_id, away_team_id, home_goals, away_goals)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param(
    "iiiii",
    $_POST['league_id'],
    $_POST['domaci'],
    $_POST['gosti'],
    $homeGoals,
    $awayGoals
);
$stmt->execute();

$matchId = $stmt->insert_id;

/* INSERT SCORERS */
$scorerStmt = $conn->prepare("
    INSERT INTO scorers (match_id, player_id, team_id)
    VALUES (?, ?, ?)
");

foreach ($homeScorers as $pid) {
    $scorerStmt->bind_param("iii", $matchId, $pid, $_POST['domaci']);
    $scorerStmt->execute();
}

foreach ($awayScorers as $pid) {
    $scorerStmt->bind_param("iii", $matchId, $pid, $_POST['gosti']);
    $scorerStmt->execute();
}

echo "<script>alert('Tekma uspešno dodana!'); window.location.href='../php_html/admin.html.php';</script>";
