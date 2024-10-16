<main id="mi-proyecto">
    <div class="login-container">
        <div class="login-box">
            <header>
                <h1>Iniciar Sesión</h1>
                <p>Ingresa a tu cuenta de EventoXpress y disfruta de tus eventos favoritos.</p>
            </header>
            <form action="../<?php echo APP_URL ?>home_user.php" method="POST">
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Teléfono</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                    <a href="../<?php echo APP_URL ?>change_password.php">¿Olvidaste tu contraseña?</a>
                </div>
                <button type="submit">Iniciar Sesión</button>
            </form>
            <p><a href="../<?php echo APP_URL ?>register.php">¿No tienes cuenta? Regístrate</a></p>
        </div>
    </div>
</main>