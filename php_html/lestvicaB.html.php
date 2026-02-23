<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles/style_lestvica.css">
    
</head>
<body>
    <?php include '../php/menu.php'; ?>
    <div class="page-layout">
        <main class="content">
            <div class="container">
                <!-- Sekcija z lestvico -->
                <div class="table-container">
                    <?php include '../php/lestvica.php'; ?>
                    <h2>Lestvica</h2>
                    <table>
                        <tr><th>Team</th><th>P</th><th>W</th><th>D</th><th>L</th><th>GF</th><th>GA</th><th>GD</th><th>Pts</th></tr>
                        <?php foreach ($rows as $r): ?>
                        <tr>
                        <td><?= $r['ime'] ?></td>
                        <td><?= $r['played'] ?></td>
                        <td><?= $r['wins'] ?></td>
                        <td><?= $r['draws'] ?></td>
                        <td><?= $r['losses'] ?></td>
                        <td><?= $r['goals'] ?></td>
                        <td><?= $r['against'] ?></td>
                        <td><?= $r['goals'] - $r['against'] ?></td>
                        <td><?= $r['wins']*3 + $r['draws'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>

                </div>

        
            </div>
        </main>
        <?php include '../php/sidebar.php'; ?>
    </div>
    <?php include '../php/footer.php'; ?>
</body>
</html>
