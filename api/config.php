<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db = "login_seguro"; // <- asegúrate que coincide con tu DB

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

define("PEPPER", "MiPepperSuperSecreta123"); // pimienta
if (!$stmt) {
    die("Error en prepare: " . $conn->error);
}

if ($stmt->execute()) {
    echo "Usuario creado correctamente";
} else {
    echo "Error: " . $stmt->error;
}
?>