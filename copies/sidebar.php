<link rel="stylesheet" href="../styles/style_sidebar.css">
<div class="sidebar">
    <?php
    // Povezava z bazo
    $conn = new mysqli('localhost', 'root', '', 'test');

    // Preveri povezavo
    if ($conn->connect_error) {
        die("Povezava z bazo ni uspela: " . $conn->connect_error);
    }

    // Dinamična tabela za lestvico LIGA A
    echo "<div class='liga'><h3>Lestvica LIGA A</h3><table><thead><tr><th>Mesto</th><th>Ekipa</th><th>Točke</th></tr></thead><tbody>";

    $queryA = "SELECT ime, tocke FROM ekipe WHERE liga = 'A' ORDER BY tocke DESC";
    $resultA = $conn->query($queryA);

    if ($resultA&&$resultA->num_rows > 0) {
        $position = 1;
        while ($row = $resultA->fetch_assoc()) {
            echo "<tr><td>" . $position++ . "</td><td>" . $row['ime'] . "</td><td>" . $row['tocke'] . "</td></tr>";
        }
    } else {
        echo "<tr><td colspan='3'>Ni podatkov za LIGO A</td></tr>";
    }
    echo "</tbody></table></div>";

    // Dinamična tabela za lestvico LIGA B
    echo "<div class='liga'><h3>Lestvica LIGA B</h3><table><thead><tr><th>Mesto</th><th>Ekipa</th><th>Točke</th></tr></thead><tbody>";

    $queryB = "SELECT ime, tocke FROM ekipe WHERE liga = 'B' ORDER BY tocke DESC";
    $resultB = $conn->query($queryB);

    if ($resultB&&$resultB->num_rows > 0) {
        $position = 1;
        while ($row = $resultB->fetch_assoc()) {
            echo "<tr><td>" . $position++ . "</td><td>" . $row['ime'] . "</td><td>" . $row['tocke'] . "</td></tr>";
        }
    } else {
        echo "<tr><td colspan='3'>Ni podatkov za LIGO B</td></tr>";
    }
    echo "</tbody></table></div>";

    // Dinamična tabela za strelce LIGA B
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

    // Zapri povezavo z bazo
    $conn->close();
    ?>
</div>
