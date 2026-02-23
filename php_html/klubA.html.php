<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles/style_klubi.css">
    <title>Klubi Liga A</title>
    
</head>
<body>
<?php include '../php/menu.php'; ?>
    <div class="page-layout">
        <main class="content">
            <div class="container">
                <!-- Display list of clubs -->
                <h2>Seznam klubov</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Ime kluba</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Povežemo se z bazo in pridobimo seznam klubov
                        $conn = new mysqli('localhost', 'root','', 'test');

                        if ($conn->connect_error) {
                            die("Povezava z bazo ni uspela: " . $conn->connect_error);
                        }

                        $query = "SELECT team_id, ime, league_id FROM teams WHERE league_id='1' ORDER BY ime ASC";
                        $result = $conn->query($query);

                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr><td>{$row['ime']}</td></tr>";
                            }
                        } else {
                            echo "<tr><td colspan='2'>Ni najdenih klubov.</td></tr>";
                        }

                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
        <div class="sidebar"><?php include '../php/sidebar.php'; ?></div>

    </div>
<?php include '../php/footer.php'; ?>
</body>
</html>
