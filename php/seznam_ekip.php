<?php
/*
$conn = new mysqli('localhost', 'root', '', 'test');

if ($conn->connect_error) {
    die("Povezava z bazo ni uspela: " . $conn->connect_error);
}

// Accept GET or POST (GET is better for AJAX)
$league = $_GET['league'] ?? $_POST['league'] ?? 'A';

// Convert A/B → 1/2
$leagueId = ($league === "A") ? 1 : 2;

// Query teams
$stmt = $conn->prepare("SELECT team_id, name FROM teams WHERE league_id = ?");
$stmt->bind_param("i", $leagueId);
$stmt->execute();
$result = $stmt->get_result();

// Output <option> elements
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<option value='{$row['team_id']}'>{$row['name']}</option>";
    }
} else {
    echo "<option disabled>Ni ekip v tej ligi</option>";
}

$conn->close();*/
?>





<?php
                
                        $conn = new mysqli('localhost', 'root', '', 'test');

                        if ($conn->connect_error) {
                            die("Povezava z bazo ni uspela: " . $conn->connect_error);
                        }

                        // Pridobivanje seznam ekip
                        $sql = "SELECT team_id,ime FROM teams";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='{$row['team_id']}'>{$row['ime']}</option>";
                            }
                        } else {
                            echo "<option disabled>Ni ekip za brisanje</option>";
                        }

                        $conn->close();*/
                        ?>