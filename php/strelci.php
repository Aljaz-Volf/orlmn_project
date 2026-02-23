<?php
$conn = new mysqli('localhost', 'root', '', 'test');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "
    SELECT 
        p.name, 
        t.ime AS team, 
        COUNT(g.goal_id) AS goals
    FROM players p
    LEFT JOIN goals g ON p.player_id = g.scorer_id
    JOIN teams t ON t.team_id = p.team_id
    GROUP BY p.player_id
    ORDER BY goals DESC
";

$result = $conn->query($sql);


if($result === false) {
    die("SQL ERROR: " . $conn->error);
}

$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}
