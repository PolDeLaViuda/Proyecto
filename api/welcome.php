<?php
require "config.php";

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

// ⏱️ logout por inactividad (10s)
if (isset($_SESSION["last_activity"]) && time() - $_SESSION["last_activity"] > 10) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$_SESSION["last_activity"] = time();
?>

<!DOCTYPE html>
<html>
<head>
    <script>
        let tiempo = 10;
        let timer = setInterval(() => {
            tiempo--;
            document.getElementById("contador").innerText = tiempo;
            if (tiempo <= 0) {
                window.location.href = "logout.php";
            }
        }, 1000);

        document.addEventListener("mousemove", () => tiempo = 10);
        document.addEventListener("keypress", () => tiempo = 10);
    </script>
</head>
<body>
    <h1>Bienvenido, <?= $_SESSION["usuario"] ?> 👋</h1>
    <p>Se cerrará sesión en <span id="contador">10</span> segundos por inactividad</p>
    <a href="logout.php">Cerrar sesión</a>
</body>
</html>