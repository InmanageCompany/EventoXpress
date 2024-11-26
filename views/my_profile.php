<?php
// Iniciar sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar si el usuario está autenticado
if (!isset($_SESSION['user'])) {
    die('Error: Usuario no autenticado.');
}

// Usar directamente los datos del usuario de la sesión
$user = $_SESSION['user']; // Información del usuario guardada en la sesión

// Conectar a la base de datos
$conn = new mysqli('localhost', 'root', '', 'eventoxpress');

// Verificar conexión
if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}

// Aquí ya no es necesario hacer una consulta SQL porque ya tienes los datos en la sesión
?>

<main id="profile">
    <div class="container">
        <div class="agrupbutton">
            <form action="">
                <button type="submit" id="buttagrup">Mi perfil</button>
            </form>

            <form action="">
                <button type="submit" id="buttagrup2">Mis eventos</button>
            </form>

            <form action="">
                <button type="submit" id="buttagrup3">Favoritos</button>
            </form>

            <form action="<?php echo APP_URL ?>../log_out.php">
                <button type="submit" id="buttagrup4">Cerrar sesión</button>
            </form>

            <form>
                <button onclick="history.back()" type="button" id="buttagrup5">Volver</button>
            </form>
        </div>

        <div class="profile-info">
            <div class="image_profile">
                <img src="<?php echo !empty($user['photo']) ? APP_URL . '../views/img/' . $user['photo'] : APP_URL . '../views/img/foto-de-perfil.png'; ?>" alt="perfil" class="profile">
            </div>
            <h1>Mi perfil</h1>
            <h2><?php echo htmlspecialchars($user['user_name']); ?></h2>
            <div class="posbarra">
                <hr class="barra">
            </div>
            <p class="feature">Nombre completo:</p>
            <div class="agrupp_p">
                <p><?php echo htmlspecialchars($user['full_name']); ?></p>
                <img src="<?php echo APP_URL ?>../views/icons/pencil.png">
            </div>
            <p class="feature">E-mail:</p>
            <div class="agrupp_p">
                <p><?php echo htmlspecialchars($user['email']); ?></p>
                <img src="<?php echo APP_URL ?>../views/icons/pencil.png">
            </div>
            <p class="feature">Teléfono:</p>
            <div class="agrupp_p">
                <p><?php echo htmlspecialchars($user['phone']); ?></p>
                <img src="<?php echo APP_URL ?>../views/icons/pencil.png">
            </div>
            <p class="feature">Contraseña</p>
            <div class="agrupp_p">
                <p><?php echo htmlspecialchars($user['password']); ?></p>
                <a href="<?php echo APP_URL ?>../change_password.php"><img src="<?php echo APP_URL ?>../views/icons/pencil.png"></a>
            </div>         
            <p class="feature">DNI:</p>
            <p><?php echo htmlspecialchars($user['dni']); ?></p>
            <p class="feature">Fecha de nacimiento:</p>
            <p><?php echo htmlspecialchars($user['birthdate']); ?></p>
        </div>
    </div>
    <br><br><br><br>
</main>

<?php
$conn->close();
?>