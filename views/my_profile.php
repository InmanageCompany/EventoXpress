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
$user = $_SESSION['user'];

// Conectar a la base de datos
$conn = new mysqli('localhost', 'root', '', 'eventoxpress');

// Verificar conexión
if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}
?>

<main id="profile">
    <div class="container">
        <!-- Botones de navegación -->
        <div class="agrupbutton">
            <form action="">
                <button type="submit" id="buttagrup">Mi perfil</button>
            </form>
            <form action="form_eventP.php">
                <button type="submit" id="buttagrup2">Crear evento</button>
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

        <!-- Información del perfil -->
        <div class="profile-info">
            <div class="image_profile">
                <img src="<?php echo !empty($user['photo']) ? APP_URL . '../views/img/' . $user['photo'] : APP_URL . '../views/img/foto-de-perfil.png'; ?>" alt="perfil" class="profile">
            </div>
            <h1>Mi perfil</h1>
            <h2><?php echo htmlspecialchars($user['user_name']); ?></h2>
            <div class="posbarra">
                <hr class="barra">
            </div>

            <!-- Nombre Completo -->
            <p class="feature">Nombre completo:</p>
            <div class="agrupp_p">
                <p id="full_name_display"><?php echo htmlspecialchars($user['full_name']); ?></p>
                <img src="<?php echo APP_URL ?>../views/icons/pencil.png" id="edit_full_name" onclick="showEditForm('full_name')" style="cursor: pointer;">
                <form id="full_name_form" action="update_profile.php" method="POST" style="display: none;">
                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                    <button type="submit">Actualizar</button>
                </form>
            </div>

            <!-- Email -->
            <p class="feature">E-mail:</p>
            <div class="agrupp_p">
                <p id="email_display"><?php echo htmlspecialchars($user['email']); ?></p>
                <img src="<?php echo APP_URL ?>../views/icons/pencil.png" id="edit_email" onclick="showEditForm('email')" style="cursor: pointer;">
                <form id="email_form" action="update_profile.php" method="POST" style="display: none;">
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    <button type="submit">Actualizar</button>
                </form>
            </div>

            <!-- Teléfono -->
            <p class="feature">Teléfono:</p>
            <div class="agrupp_p">
                <p id="phone_display"><?php echo htmlspecialchars($user['phone']); ?></p>
                <img src="<?php echo APP_URL ?>../views/icons/pencil.png" id="edit_phone" onclick="showEditForm('phone')" style="cursor: pointer;">
                <form id="phone_form" action="update_profile.php" method="POST" style="display: none;">
                    <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                    <button type="submit">Actualizar</button>
                </form>
            </div>

            <!-- Contraseña -->
            <p class="feature">Contraseña:</p>
            <div class="agrupp_p">
                <p>******</p>
                <a href="<?php echo APP_URL ?>../change_password.php">
                    <img src="<?php echo APP_URL ?>../views/icons/pencil.png" alt="Editar Contraseña">
                </a>
            </div>

            <!-- Datos adicionales -->
            <p class="feature">DNI:</p>
            <p><?php echo htmlspecialchars($user['dni']); ?></p>
            <p class="feature">Fecha de nacimiento:</p>
            <p><?php echo htmlspecialchars($user['birthdate']); ?></p>

            <!-- Mensajes de éxito o error -->
            <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                <p style="color: green;">¡Datos actualizados con éxito!</p>
            <?php elseif (isset($_GET['error'])): ?>
                <p style="color: red;"><?php echo htmlspecialchars($_GET['error']); ?></p>
            <?php endif; ?>
        </div>
    </div>
    <br><br><br><br>
</main>

<?php
$conn->close();
?>

<script>
    function showEditForm(field) {
        document.getElementById(field + '_display').style.display = 'none';
        document.getElementById(field + '_form').style.display = 'block';
    }
</script>
