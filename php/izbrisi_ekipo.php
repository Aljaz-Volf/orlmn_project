<?php
$conn = new mysqli('localhost', 'root', '', 'test');

if ($conn->connect_error) {
    die("Povezava z bazo ni uspela: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ekipa'])) {
    $id = (int)$_POST['ekipa'];

    $sql = "DELETE FROM teams WHERE team_id = $id";

    if ($conn->query($sql) === TRUE) {

        echo "<script>
                alert('Ekipa uspešno izbrisana!');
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

$conn->close();
?>
