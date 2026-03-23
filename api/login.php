<?php
require "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT password_hash FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($hash);
        $stmt->fetch();

        if (password_verify($password . PEPPER, $hash)) {
            $_SESSION["usuario"] = $usuario;
            $_SESSION["last_activity"] = time();
            header("Location: welcome.php");
            exit;
        }
    }
    echo "Usuario o contraseña incorrectos";
}
?>

<form method="POST">
    <input type="text" name="usuario" placeholder="Usuario" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <button type="submit">Login</button>
</form>