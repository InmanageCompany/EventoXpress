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

// Mostrar mensaje de éxito si la actualización fue exitosa
if (isset($_GET['success'])) {
    echo "<p style='color: green;'>¡Perfil actualizado con éxito!</p>";
}

// Mostrar mensaje de error si la contraseña es incorrecta
if (isset($_GET['error'])) {
    echo "<p style='color: red;'>Error: " . htmlspecialchars($_GET['error']) . "</p>";
}

// Conectar a la base de datos
$conn = new mysqli('localhost', 'root', '', 'eventoxpress');

// Verificar conexión
if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}
?>

<main id="profile">
    <div class="container">
        <div class="agrupbutton">
            <form action="">
                <button type="submit" id="buttagrup">Mi perfil</button>
            </form>

            <form action="form_eventP.php">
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
                <!-- Botón de editar perfil -->
                <form action="<?php echo APP_URL ?>update_profile.php" method="POST">
                    <button type="submit" class="buttprofile">Editar perfil</button>
                </form>
            </div>
            <h1>Mi perfil</h1>
            <h2><?php echo htmlspecialchars($user['user_name']); ?></h2>
            <div class="posbarra">
                <hr class="barra">
            </div>
            <p class="feature">Nombre completo:</p>
            <p><?php echo htmlspecialchars($user['full_name']); ?></p>
            <p class="feature">E-mail:</p>
            <p><?php echo htmlspecialchars($user['email']); ?></p>
            <p class="feature">DNI:</p>
            <p><?php echo htmlspecialchars($user['dni']); ?></p>
            <p class="feature">Fecha de nacimiento:</p>
            <p><?php echo htmlspecialchars($user['birthdate']); ?></p>
            <div class="agrupp_p">
                <p class="feature">Teléfono:</p>
                <p><?php echo htmlspecialchars($user['phone']); ?></p>
            </div>

            <!-- Formulario para editar datos -->
            <form action="update_profile.php" method="POST">
                <h3>Editar Datos</h3>
                <label for="full_name">Nombre Completo</label>
                <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>

                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

                <label for="phone">Teléfono</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>

                <!-- Sección de contraseña -->
                <label for="change_password">¿Deseas cambiar la contraseña?</label>
                <input type="checkbox" id="change_password" name="change_password" onclick="togglePasswordFields()">

                <div id="password_fields" style="display: none;">
                    <label for="current_password">Contraseña Actual</label>
                    <input type="password" id="current_password" name="current_password" placeholder="Contraseña actual" required>

                    <label for="new_password">Nueva Contraseña</label>
                    <input type="password" id="new_password" name="new_password" placeholder="Nueva contraseña">

                    <label for="confirm_new_password">Confirmar Nueva Contraseña</label>
                    <input type="password" id="confirm_new_password" name="confirm_new_password" placeholder="Confirmar nueva contraseña">
                </div>

                <button type="submit">Guardar cambios</button>
            </form>
        </div>
    </div>
    <br><br><br><br>
</main>

<?php
$conn->close();
?>

<script>
function togglePasswordFields() {
    var passwordFields = document.getElementById('password_fields');
    passwordFields.style.display = (passwordFields.style.display === 'none') ? 'block' : 'none';
}
</script>
