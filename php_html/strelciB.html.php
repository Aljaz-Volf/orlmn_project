
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles/style_strelci.css">

</head>
<body>
    <?php include '../php/menu.php'; ?>
    <div class="page-layout">
        <main class="content">
            <div class="container">
                <?php include '../php/strelci.php'; ?>
                <h2>Top Scorers</h2>

                    <table >
                        <tr>
                            <th>Player</th>
                            <th>Team</th>
                            <th>Goals</th>
                        </tr>

                        <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['name']) ?></td>
                            <td><?= htmlspecialchars($r['team']) ?></td>
                            <td><?= $r['goals'] ?></td>
                        </tr>
                        <?php endforeach; ?>

                    </table>
            </div>
        </main>
        <?php include '../php/sidebar.php'; ?>
    </div>
    <?php include '../php/footer.php'; ?>
</body>
</html>
