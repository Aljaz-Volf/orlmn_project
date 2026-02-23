<?php

// Povezava z bazo
$conn = new mysqli('localhost', 'root', '', 'test');

// Preveri povezavo
if ($conn->connect_error) {
    die("Povezava z bazo ni us0pela: " . $conn->connect_error);
}

// Preveri, če je bilo poslano ime ekipe
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ime'], $_POST['league_id'])) {
    $ime = $conn->real_escape_string($_POST['ime']);
    $liga = $conn->real_escape_string($_POST['league_id']);
    // SQL za vstavljanje ekipe
    $sql1 = "INSERT INTO teams (ime,league_id) VALUES ('$ime','$liga')";
    
    if ($conn->query($sql1) === TRUE) {
         echo "<script>
                alert('Ekipa uspešno dodana!');
                window.location.href = '../php_html/admin.html.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Napaka: " . $conn->error . "');
                window.location.href = '../php_html/admin.html.php';
              </script>";
        exit;
    }
}

exit;

?>


