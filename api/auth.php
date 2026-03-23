<?php
$conn = new mysqli("localhost", "root", "", "sistema_login");

$data = json_decode(file_get_contents('php://input'), true);

if ($data['action'] === 'register') {
    $nombre = $data['name'];
    $email = $data['email'];
    $pass = password_hash($data['password'], PASSWORD_DEFAULT); // Seguridad básica

    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, password_hash) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $email, $pass);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
}
?>