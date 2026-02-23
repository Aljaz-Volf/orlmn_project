<link rel="stylesheet" href="../styles/style_sidebar.css">
<div class="sidebar">
    <?php
    // Povezava z bazo
    $conn = new mysqli('localhost', 'root', '', 'test');

    if ($conn->connect_error) {
        die("Povezava z bazo ni uspela: " . $conn->connect_error);
    }

    // --------------------------------------
    // FUNCTION: Get standings for given league
    // --------------------------------------
    function getStandings($conn, $leagueId) {
        $sql = "
            SELECT 
                t.team_id,
                t.ime,
                -- wins
                SUM(
                    CASE 
                        WHEN t.team_id = m.home_team_id AND m.home_goals > m.away_goals THEN 1
                        WHEN t.team_id = m.away_team_id AND m.away_goals > m.home_goals THEN 1
                        ELSE 0
                    END
                ) AS wins,

                -- draws
                SUM(
                    CASE 
                        WHEN m.home_goals = m.away_goals THEN 1
                        ELSE 0
                    END
                ) AS draws

            FROM teams t
            LEFT JOIN matches m
                ON t.team_id = m.home_team_id OR t.team_id = m.away_team_id
            WHERE t.league_id = $leagueId
            GROUP BY t.team_id
            ORDER BY (wins * 3 + draws) DESC;
        ";

        return $conn->query($sql);
    }

    // --------------------------------------
    // LIGA A
    // --------------------------------------
 echo "<div class='liga'>
        <h3>Lestvica LIGA A</h3>
        <table>
            <thead>
                <tr>
                    <th>Mesto</th>
                    <th>Ekipa</th>
                    <th>Točke</th>
                </tr>
            </thead>
            <tbody>";
            
$queryA = "
    SELECT team_name, points 
    FROM league_standings 
    WHERE league_id = 1
    ORDER BY points DESC
";

$resultA = $conn->query($queryA);

$position = 1;

if ($resultA && $resultA->num_rows > 0) {
    while ($row = $resultA->fetch_assoc()) {
        echo "<tr>
                <td>{$position}</td>
                <td>{$row['team_name']}</td>
                <td>{$row['points']}</td>
              </tr>";
        $position++;
    }
} else {
    echo "<tr><td colspan='3'>Ni podatkov za LIGO A</td></tr>";
}

echo "</tbody></table></div>";


echo "<div class='liga'>
        <h3>Lestvica LIGA B</h3>
        <table>
            <thead>
                <tr>
                    <th>Mesto</th>
                    <th>Ekipa</th>
                    <th>Točke</th>
                </tr>
            </thead>
            <tbody>";

$queryB = "
    SELECT team_name, points 
    FROM league_standings 
    WHERE league_id = 2
    ORDER BY points DESC
";

$resultB = $conn->query($queryB);

$position = 1;

if ($resultB && $resultB->num_rows > 0) {
    while ($row = $resultB->fetch_assoc()) {
        echo "<tr>
                <td>{$position}</td>
                <td>{$row['team_name']}</td>
                <td>{$row['points']}</td>
              </tr>";
        $position++;
    }
} else {
    echo "<tr><td colspan='3'>Ni podatkov za LIGO B</td></tr>";
}

echo "</tbody></table></div>";

    // --------------------------------------
    // STRELCI (unchanged)
    // --------------------------------------
    echo "<div class='liga'><h3>Strelci LIGA B</h3>";

    $queryScorersB = "SELECT ime, priimek, goli FROM strelci ORDER BY goli DESC LIMIT 5";
    $resultScorersB = $conn->query($queryScorersB);

    if ($resultScorersB->num_rows > 0) {
        while ($row = $resultScorersB->fetch_assoc()) {
            echo "<p>" . $row['ime'] . " " . $row['priimek'] . " - " . $row['goli'] . " golov</p>";
        }
    } else {
        echo "<p>Ni podatkov za strelce LIGA B</p>";
    }

    echo "</div>";

    $conn->close();
    ?>
</div>
