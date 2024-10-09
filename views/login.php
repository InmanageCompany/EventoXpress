<body class="mi-proyecto">
    <div class="login-container">
        <div class="login-box">
            <h1>Iniciar Sesión</h1>
            <p>Ingresa A Tu Cuenta De EventoXpress Y Disfruta De Tus Eventos Favoritos.</p>
            <form action="../<?php echo APP_URL?>home_user.php">
                <input type="email" placeholder="Correo Electrónico" required>
                <input type="tel" placeholder="Teléfono" required>
                <input type="password" placeholder="Contraseña" required>
                <a href="../<?php echo APP_URL?>change_password.php">¿Olvidaste Tu Contraseña?</a>
                <button type="submit">Iniciar Sesión</button>
            </form>
            <p><a href="../<?php echo APP_URL?>register.php">¿No Tenés Cuenta? Registrate</a></p>
        </div>
    </div>
</body>