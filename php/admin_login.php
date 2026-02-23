<?php

session_start();


?>

<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <title>Admin prijava</title>
    <link rel="stylesheet" href="../styles/style_admin.css">
</head>

<body>

<div class="login-box">
    <h1>Admin prijava</h1>
    
    <form action="../php/admin_check_log.php" method="POST">
        <div class="input-group">
            <label>Uporabniško ime</label>
            <input type="text" name="username" required>
        </div>

        <div class="input-group">
            <label>Geslo</label>
            <input type="password" id="password" name="password" required>

            <!-- small eye icon -->
            <span class="toggle-password" onclick="togglePassword()">👁️</span>
        </div>

        <button type="submit">Prijava</button>
        <a href="../php_html/index.html.php" class="back-link">Nazaj</a>
    </form>
</div>

<script>
function togglePassword() {
    const pass = document.getElementById("password");
    if (pass.type === "password") {
        pass.type = "text";
    } else {
        pass.type = "password";
    }
}
</script>

</body>
</html>
