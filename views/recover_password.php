<main id="recover_password">
    <div class="container">
        <main class="recover">
            <h1>Recuperar Contraseña</h1>
            <p>Escribe la dirección de correo electrónico que usaste para registrarte. Te enviaremos un correo con tu nueva contraseña.</p>
            <br>
            <form action="<?php echo APP_URL ?>../index.php">
                <input type="email" id="email" name="email" placeholder="Correo Electrónico" required>
                <br><br>
                <button type="submit" aria-label="Recuperar contraseña">Recuperar Contraseña</button>
            </form>
            <br>
            <p>¿No tenés cuenta? <a href="<?php echo APP_URL ?>../register.php" class="link_recover">Regístrate</a></p><br>
            <p>O, por el contrario, <a href="<?php echo APP_URL ?>../login_email.php" class="link_recover">¿Ya estás registrado?</a></p>
        </main>
    </div>
</main>