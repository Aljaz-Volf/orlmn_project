<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ORLMN DPM GORNJA RADGONA</title>
    <link rel="stylesheet" href="../styles/style.css">

</head>
<body>
<?php include '../php/menu.php'; ?>

<div class="page-layout">
    <main class="content">
        <div class="content">
                <?php
                // Dinamično nalaganje vsebine
                if (isset($_GET['page'])) {
                    $page = $_GET['page'];
                    if (file_exists($page . '.php')) {
                        include($page . '.php');
                    } else {
                        echo "<h2>Stran ne obstaja!</h2>";
                    }
                } else {
                    echo "<h2>Dobrodošli na ORLMN DPM GORNJA RADGONA</h2>
                        <p>Tu boste našli vse informacije o Ligi, vključno z lestvicami, strelci in ostalimi statističnimi podatki.</p>";
                }
                ?>
        </div>
    </main>

    <?php include '../php/sidebar.php'; ?>
</div>
 <?php include '../php/footer.php'; ?>
</body>
</html>
