<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin</title>

</head>
<body>
    
    <?php include '../php/menu.php'; ?>
<button type="button"><a href="../test_phase/add_match.php">Test</a></button>
<link rel="stylesheet" href="../styles/style_add_del.css">
<div class="page-layout">
    <main class="content">
        <div class="container">
                <h2>Dodaj novo ekipo</h2>
                <form action="../php/dodaj_ekipo.php" method="post">
                    <label for="ime">Ime ekipe:</label>
                    <input type="text" id="ime" name="ime" required>
                        <label for="ime">Liga:</label>
                        <select id="league_id" name="league_id" required>
                            <option value="1">A</option>
                            <option value="2">B</option>
                        </select>
                    <button type="submit" class="green">Dodaj ekipo</button>
                </form>
            <!-- <a href="../php_html/klubB.html.php" class="back-link">Nazaj na klube</a>-->
            
                <h2>Izbriši ekipo</h2>
                <form action="../php/izbrisi_ekipo.php" method="post">
                    <label for="ekipa">Izberite ekipo za brisanje:</label>
                    <select id="ekipa" name="ekipa" required>
                        <?php $conn = new mysqli('localhost', 'root', '', 'test');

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

                        $conn->close()?>
                    </select>
                    <button type="submit" class ="red">Izbriši ekipo</button>
                </form>
                <!--<a href="../php_html/klubB.html.php" class="back-link">Nazaj na klube</a>-->
        </div>
        <div class="container">
                <script src="../js/load_igralce.js"></script>
                <script src="../js/dodaj_strelca.js"></script>
                
      
            <form action="../php/add_tekma.php" method="post">

                    <label for="liga">Liga:</label>
                    <select id="liga" name="league_id" required>
                        <option value="1">A</option>
                        <option value="2">B</option>
                    </select>

                    <label for="domaci">Domači:</label>
                    <select id="domaci" name="domaci"></select>

                    <label for="gosti">Gosti:</label>
                    <select id="gosti" name="gosti"></select>

                    <label>Domači – Strelci:</label>
                    <select id="home_players"></select>
                    <button type="button" onclick="addScorer('home')">Add goal</button>

                    <ul id="home_goals"></ul>

                    <label>Gosti – Strelci:</label>
                    <select id="away_players"></select>
                    <button type="button" onclick="addScorer('away')">Add goal</button>

                    <ul id="away_goals"></ul>

                    <!-- Hidden inputs that will be sent -->
                    <input type="hidden" name="home_scorers" id="home_scorers">
                    <input type="hidden" name="away_scorers" id="away_scorers">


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
