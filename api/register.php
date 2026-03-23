<?php
require "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $password = $_POST["password"];

    // SAL automática + PIMIENTA manual
    $passwordPepper = $password . PEPPER;
    $hash = password_hash($passwordPepper, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO usuarios (usuario, password_hash) VALUES (?,?)");
    $stmt->bind_param("ss", $usuario, $hash);

    if ($stmt->execute()) {
        echo "Usuario creado correctamente";
    } else {
        echo "Error: usuario ya existe";
    }
}
?>

<form method="POST">
    <input type="text" name="usuario" placeholder="Usuario" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <button type="submit">Registrarse</button>
</form>