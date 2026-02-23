<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Izbriši ekipo</title>
    <link rel="stylesheet" href="../styles/style_add_del.css">
</head>
<body>
    <div class="container">
        <h2>Izbriši ekipo</h2>
        <form action="../php/izbrisi_ekipo.php" method="post">
            <label for="ekipa">Izberite ekipo za brisanje:</label>
            <select id="ekipa" name="ekipa" required>
                <?php
                // Povezava z bazo
                $conn = new mysqli('localhost', 'root', '', 'nogomet');

                if ($conn->connect_error) {
                    die("Povezava z bazo ni uspela: " . $conn->connect_error);
                }

                // Pridobivanje seznam ekip
                $sql = "SELECT id, ime FROM ekipe";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='{$row['id']}'>{$row['ime']}</option>";
                    }
                } else {
                    echo "<option disabled>Ni ekip za brisanje</option>";
                }

                $conn->close();
                ?>
            </select>
            <button type="submit" class ="red">Izbriši ekipo</button>
        </form>
        <a href="../php_html/klubB.html.php" class="back-link">Nazaj na klube</a>
    </div>
</body>
</html>
