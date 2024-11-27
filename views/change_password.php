<?php
// Verificar si la sesión ya está iniciada antes de llamarla
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar si el usuario está autenticado
if (!isset($_SESSION['user'])) {
    die('Error: Usuario no autenticado.');
}

// Conectar a la base de datos
$conn = new mysqli('localhost', 'root', '', 'eventoxpress');

// Verificar conexión
if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}

// Verificar si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user']['id'];
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $repeat_password = $_POST['repeat_password'];

    // Verificar si la nueva contraseña y la repetida coinciden
    if ($new_password !== $repeat_password) {
        $error = "Las contraseñas no coinciden.";
    } elseif (strlen($new_password) < 8 || !preg_match('/[A-Z]/', $new_password) || !preg_match('/[a-z]/', $new_password) || !preg_match('/[0-9]/', $new_password)) {
        $error = "La nueva contraseña debe tener al menos 8 caracteres, con una mayúscula, una minúscula y un número.";
    } else {
        // Obtener la contraseña actual del usuario
        $result = $conn->query("SELECT password FROM users WHERE id = $user_id");
        $user = $result->fetch_assoc();

        // Verificar si la contraseña actual es correcta
        if (!password_verify($old_password, $user['password'])) {
            $error = "La contraseña anterior es incorrecta.";
        } else {
            // Encriptar la nueva contraseña
            $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

            // Actualizar la contraseña en la base de datos
            $conn->query("UPDATE users SET password = '$hashed_password' WHERE id = $user_id");

            // Redirigir al perfil con un mensaje de éxito
            header('Location: my_profile.php?success=2');
            exit();
        }
    }
}
?>

<main id="change_password">
    <div class="container">
        <div class="cover">
            <h1>Cambiar contraseña</h1>
            <p>Crea una nueva contraseña. Debe tener al menos 8 caracteres, incluyendo una mayúscula, una minúscula y un número.</p>
            <form action="<?php echo APP_URL ?>../change_password_cont.php" method="POST">
                <input type="password" id="old_password" name="old_password" placeholder="Contraseña anterior" required>
                <br>
                <input type="password" id="new_password" name="new_password" placeholder="Contraseña nueva" required>
                <br>
                <input type="password" id="repeat_password" name="repeat_password" placeholder="Repetir contraseña" required>
                <br><br>
                <?php 	
                error_reporting(0);
                $Mensaje = $_GET['error'];
                echo $Mensaje;
                ?> <br><br>
                <button type="submit">Cambiar contraseña</button>
                <br><br>
                <button type="button" onclick="history.back()">Volver</button> <!-- Cambié a button de tipo button para no enviar el formulario -->
            </form>
        </div>
    </div>
</main>
<?php
$conn->close();
?>
