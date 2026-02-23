
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin</title>

</head>
<body>
    

<link rel="stylesheet" href="../styles/style_add_del.css">
<div class="page-layout">
    <main class="content">
        <div class="container">
                <h2>Dodaj novo ekipo</h2>
                <form action="../php/dodaj_ekipo.php" method="post">
                    <label for="ime">Ime ekipe:</label>
                    <input type="text" id="ime" name="ime" required>
                        <label for="ime">Liga:</label>
                        <select id="liga" name="liga" required>
                            <option value="A">A</option>
                            <option value="B">B</option>
                        </select>
                    <button type="submit" class="green">Dodaj ekipo</button>
                </form>
            <!-- <a href="../php_html/klubB.html.php" class="back-link">Nazaj na klube</a>-->
            
                <h2>Izbriši ekipo</h2>
                <form action="../php/izbrisi_ekipo.php" method="post">
                    <label for="ekipa">Izberite ekipo za brisanje:</label>
                    <select id="ekipa" name="ekipa" required>
                        <?php include '../php/seznam_ekip';?>
                    </select>
                    <button type="submit" class ="red">Izbriši ekipo</button>
                </form>
                <!--<a href="../php_html/klubB.html.php" class="back-link">Nazaj na klube</a>-->
        </div>
        <div class="container">
            <form action="../php/add_tekma.php" method="post">

                    <label for="liga">Liga:</label>
                    <select id="liga" name="liga" required>
                        <option value="A">A</option>
                        <option value="B">B</option>
                    </select>

                    <label for="domaci">Domači:</label>
                    <select id="domaci" name="domaci"></select>

                    <label for="gosti">Gosti:</label>
                    <select id="gosti" name="gosti"></select>

                    <label for="gol_domaci">Goli domači:</label>
                    <input type="number" name="gol_domaci">

                    <label for="gol_gosti">Goli gosti:</label>
                    <input type="number" name="gol_gosti">

                    <button>Add Match</button>
            </form>
                <script src="../js/nalaganje_ekip.js"></script>

        </div>
    </main>
        <?php include '../php/sidebar.php'; ?>
</div>
        <?php include '../php/footer.php'; ?>
                <script src="../js/nalaganje_ekip.js"></script>


    <!-- JS (load teams for match form)   <script src="../js/nalaganje_ekip.js" defer></script>-->
</body>
</html>





vs this




<link rel="stylesheet" href="../styles/style_add_del.css">
<div class="page-layout">
    <main class="content">
        <div class="container">
                <h2>Dodaj novo ekipo</h2>
                <form action="../php/dodaj_ekipo.php" method="post">
                    <label for="ime">Ime ekipe:</label>
                    <input type="text" id="ime" name="ime" required>
                        <label for="ime">Liga:</label>
                        <select id="liga" name="liga" required>
                            <option value="A">A</option>
                            <option value="B">B</option>
                        </select>
                    <button type="submit" class="green">Dodaj ekipo</button>
                </form>
            <!-- <a href="../php_html/klubB.html.php" class="back-link">Nazaj na klube</a>-->
            
                <h2>Izbriši ekipo</h2>
                <form action="../php/izbrisi_ekipo.php" method="post">
                    <label for="ekipa">Izberite ekipo za brisanje:</label>
                    <select id="ekipa" name="ekipa" required>
                        <?php include '../php/seznam_ekip';?>
                    </select>
                    <button type="submit" class ="red">Izbriši ekipo</button>
                </form>
                <!--<a href="../php_html/klubB.html.php" class="back-link">Nazaj na klube</a>-->
        </div>
        <div class="container">
            <form action="../php/add_tekma.php" method="post">

                    <label for="liga">Liga:</label>
                    <select id="liga" name="liga" required>
                        <option value="A">A</option>
                        <option value="B">B</option>
                    </select>

                    <label for="domaci">Domači:</label>
                    <select id="domaci" name="domaci"></select>

                    <label for="gosti">Gosti:</label>
                    <select id="gosti" name="gosti"></select>

                    <label for="gol_domaci">Goli domači:</label>
                    <input type="number" name="gol_domaci">

                    <label for="gol_gosti">Goli gosti:</label>
                    <input type="number" name="gol_gosti">

                    <button>Add Match</button>
            </form>
                <script src="../js/nalaganje_ekip.js"></script>

        </div>
    </main>
        <?php include '../php/sidebar.php'; ?>
</div>
        <?php include '../php/footer.php'; ?>
                <script src="../js/nalaganje_ekip.js"></script>
