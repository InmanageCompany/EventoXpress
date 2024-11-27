<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['user'])) {
    die('Error: Usuario no autenticado.');
}

// Obtener los datos del usuario desde la sesión
$user = $_SESSION['user'];

// Conectar a la base de datos
$conn = new mysqli('localhost', 'root', '', 'eventoxpress');
if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}

// Verificar si se enviaron los datos por POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Datos del formulario
    $full_name = $_POST['full_name'] ?? $user['full_name'];
    $email = $_POST['email'] ?? $user['email'];
    $phone = $_POST['phone'] ?? $user['phone'];

    // Validaciones
    if (strlen($full_name) < 2) {
        header("Location: my_profile.php?error=Nombre completo no válido.");
        exit();
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: my_profile.php?error=Correo electrónico no válido.");
        exit();
    }
    if (!preg_match('/^[0-9\+\-\(\) ]+$/', $phone)) {
        header("Location: my_profile.php?error=Teléfono no válido.");
        exit();
    }

    // Actualización en la base de datos
    $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?");
    $stmt->bind_param("sssi", $full_name, $email, $phone, $user['id']);

    if ($stmt->execute()) {
        $_SESSION['user']['full_name'] = $full_name;
        $_SESSION['user']['email'] = $email;
        $_SESSION['user']['phone'] = $phone;
        header("Location: my_profile.php?success=1");
    } else {
        header("Location: my_profile.php?error=Error al actualizar.");
    }

    $stmt->close();
    $conn->close();
    exit();
}
?>
