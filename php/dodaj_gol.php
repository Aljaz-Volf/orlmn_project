<?php
$conn = new mysqli('localhost', 'root', '', 'test');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$matchId = $_GET['match'] ?? null;

// Insert goal
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $conn->prepare(
        "INSERT INTO goals (match_id, scorer_id, minute) VALUES (?, ?, ?)"
    );

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param(
        "iii",
        $matchId,
        $_POST['player_id'],
        $_POST['minute']
    );

    $stmt->execute();
    $stmt->close();

    echo "Goal added!";
}

// Fetch players
$result = $conn->query("SELECT * FROM players");

if (!$result) {
    die("Query failed: " . $conn->error);
}

$players = [];
while ($row = $result->fetch_assoc()) {
    $players[] = $row;
}
?>
