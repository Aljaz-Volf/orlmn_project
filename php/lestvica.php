<?php

// Get the actual page filename, not the include file
$filename = basename($_SERVER['SCRIPT_NAME']);   // ex: "lestvicaA.html.php"

// Remove ".html.php"
$cleanName = preg_replace('/\.html\.php$/', '', $filename); // ex: "lestvicaA"

// Get the last character (A or B)
$lastChar = strtoupper(substr($cleanName, -1));

// Map to league ID
$leagueId = ($lastChar === 'A') ? 1 : 2;


$conn = new mysqli("localhost", "root", "", "test");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "
SELECT 
    t.team_id,
    t.ime,
    COUNT(m.match_id) AS played,
    SUM(CASE WHEN t.team_id = m.home_team_id AND m.home_goals > m.away_goals THEN 1
             WHEN t.team_id = m.away_team_id AND m.away_goals > m.home_goals THEN 1
             ELSE 0 END) AS wins,
    SUM(CASE WHEN m.home_goals = m.away_goals THEN 1 ELSE 0 END) AS draws,
    SUM(CASE WHEN t.team_id = m.home_team_id AND m.home_goals < m.away_goals THEN 1
             WHEN t.team_id = m.away_team_id AND m.away_goals < m.home_goals THEN 1
             ELSE 0 END) AS losses,
    SUM(CASE WHEN t.team_id = m.home_team_id THEN m.home_goals ELSE m.away_goals END) AS goals,
    SUM(CASE WHEN t.team_id = m.home_team_id THEN m.away_goals ELSE m.home_goals END) AS against
FROM teams t
LEFT JOIN matches m
    ON t.team_id = m.home_team_id OR t.team_id = m.away_team_id
WHERE t.league_id = $leagueId
GROUP BY t.team_id
ORDER BY wins DESC, draws DESC;
";

$result = $conn->query($sql);
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error); // <-- this will show the exact MySQL error
}

$rows = $result->fetch_all(MYSQLI_ASSOC);
?>