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
    // Obtener los datos del formulario
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_new_password = $_POST['confirm_new_password'];
    
    $error = ''; // Variable para guardar mensajes de error

    // Validación del email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "El correo electrónico no es válido.";
    }

    // Validación del teléfono
    if (!preg_match('/^[0-9\+\-\(\) ]+$/', $phone)) {
        $error = "El teléfono no tiene un formato válido.";
    }

    // Validación de contraseñas si se desean cambiar
    if ($new_password && $new_password !== $confirm_new_password) {
        $error = "Las contraseñas no coinciden.";
    } elseif ($new_password && strlen($new_password) < 8) {
        $error = "La nueva contraseña debe tener al menos 8 caracteres.";
    }

    // Si hay error, mostrarlo y detener el proceso
    if ($error) {
        header("Location: my_profile.php?error=" . urlencode($error));
        exit(); // Detener la ejecución para que el error se vea
    }

    // Obtener la contraseña actual del usuario desde la base de datos
    $stmt = $conn->prepare("SELECT password FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $user['id']);
    $stmt->execute();
    $stmt->bind_result($stored_password);
    $stmt->fetch();
    $stmt->close();

    // Verificar si la contraseña actual es correcta
    if (password_verify($current_password, $stored_password)) {
        // Si la contraseña es correcta, proceder con la actualización

        // Si se proporciona una nueva contraseña, encriptarla
        if ($new_password) {
            $new_password_hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $update_stmt = $conn->prepare("UPDATE usuarios SET full_name = ?, email = ?, phone = ?, password = ? WHERE id = ?");
            $update_stmt->bind_param("ssssi", $full_name, $email, $phone, $new_password_hashed, $user['id']);
        } else {
            $update_stmt = $conn->prepare("UPDATE usuarios SET full_name = ?, email = ?, phone = ? WHERE id = ?");
            $update_stmt->bind_param("sssi", $full_name, $email, $phone, $user['id']);
        }

        $update_stmt->execute();
        $update_stmt->close();

        // Actualizar los datos en la sesión
        $_SESSION['user']['full_name'] = $full_name;
        $_SESSION['user']['email'] = $email;
        $_SESSION['user']['phone'] = $phone;
        if ($new_password) {
            $_SESSION['user']['password'] = $new_password_hashed;
        }

        // Redirigir con mensaje de éxito
        header("Location: my_profile.php?success=1");
    } else {
        // Si la contraseña actual no es correcta
        header("Location: my_profile.php?error=La contraseña actual es incorrecta.");
    }

    exit();
}
?>

