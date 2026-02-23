
<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set("display_errors", 1);

$conn = new mysqli("localhost", "root", "", "test");

if ($conn->connect_error) {
    echo json_encode(["error" => $conn->connect_error]);
    exit;
}

$league_id = isset($_GET["league"]) ? intval($_GET["league"]) : 0;

// Fetch correct teams
$sql = "SELECT team_id, ime FROM teams WHERE league_id = $league_id ORDER BY ime";
$result = $conn->query($sql);

if (!$result) {
    echo json_encode(["sql_error" => $conn->error]);
    exit;
}

$teams = [];
while ($row = $result->fetch_assoc()) {
    $teams[] = $row;
}

echo json_encode($teams);
?>