<main id="login">
    <div class="login-container">
        <div class="login-box">
            <header>
                <h1>Iniciar Sesión</h1>
                <p>Ingresa a tu cuenta de EventoXpress y disfruta de tus eventos favoritos.</p>
                <br>
                <?php 	
                error_reporting(0);
                $Mensaje = $_GET['error'];
                echo $Mensaje;
                ?>
            </header>
            <form action="../<?php echo APP_URL ?>validacion_email.php" method="POST">
                <div class="form-group">
                    <input type="email" id="email" name="email" placeholder="Correo Electrónico" required>
                </div>
                <div class="form-group">
                    <input type="password" id="password" name="password" placeholder="Contraseña" required>
                    <br><br>
                    <a href="../<?php echo APP_URL ?>login_phone.php">¿Querés iniciar sesión con teléfono?</a>
                    <br><br>
                    <a href="../<?php echo APP_URL ?>recover_password.php">¿Olvidaste tu contraseña?</a>
                </div>
                <br>
                <button type="submit">Iniciar Sesión</button>
            </form>
            <br>
            <p><a href="../<?php echo APP_URL ?>register.php">¿No tenés cuenta? Regístrate</a></p>
        </div>
        <br>
    </div>
</main>