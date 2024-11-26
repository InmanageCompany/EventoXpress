<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['user'])) {
    die('Error: Usuario no autenticado.');
}

// Conectar a la base de datos
$conn = new mysqli('localhost', 'root', '', 'eventoxpress');
if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $field = $_POST['field'] ?? null; // Campo a actualizar
    $value = $_POST['value'] ?? null; // Nuevo valor

    // Validar que el campo y valor no estén vacíos
    if ($field && $value) {
        // Prevenir inyección SQL y actualizar dinámicamente
        $stmt = $conn->prepare("UPDATE usuarios SET $field = ? WHERE id = ?");
        $stmt->bind_param("si", $value, $_SESSION['user']['id']);

        if ($stmt->execute()) {
            // Actualizar los datos en la sesión
            $_SESSION['user'][$field] = $value;
            header("Location: my_profile.php?success=" . urlencode("$field actualizado con éxito"));
        } else {
            header("Location: my_profile.php?error=" . urlencode("Error al actualizar $field"));
        }

        $stmt->close();
    } else {
        header("Location: my_profile.php?error=Datos inválidos");
    }
}

$conn->close();
?>
