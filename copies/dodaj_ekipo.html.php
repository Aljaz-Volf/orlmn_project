<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj ekipo</title>
    <link rel="stylesheet" href="../styles/style_add_del.css">
</head>
<body>
    <div class="container">
        <h2>Dodaj novo ekipo</h2>
        <form action="../php/dodaj_ekipo.php" method="post">
            <label for="ime">Ime ekipe:</label>
            <input type="text" id="ime" name="ime" required>
            <button type="submit" class="green">Dodaj ekipo</button>
        </form>
        <a href="../php_html/klubB.html.php" class="back-link">Nazaj na klube</a>
    </div>
</body>
</html>
