<main id="register">
    <div class="eventoxpress">
        <header>
            <h1>Regístrate</h1>
            <p>Registra tu cuenta en Eventoxpress y disfruta de tus <br> eventos favoritos.</p>
            <br>
            <br>
        </header>
        <main class="registrate">
            <form action="<?php echo APP_URL?>../drivers/driver_registro2.php" method="POST">
                <input type="text" name="fullname" placeholder="Nombre Completo" required>
                <br>
                <input type="text" name="username" placeholder="Nombre de Usuario" required>
                <br>
                <input type="email" name="email" placeholder="Correo Eléctrónico" required>
                <br>
                <input type="text" name="dni" placeholder="DNI" required>
                <br>
                <input type="date" name="birthdate" required>
                <br>
                <select name="gender" placeholder="Género" required>
                    <option value="" disabled selected>Género</option>
                    <option value="masc">Masculino</option>
                    <option value="fem">Femenino</option>
                    <option value="otr">Otro</option>
                    <option value="pref">Prefiero No Decirlo</option>
                </select>
                <br>
                <input type="tel" name="phone" placeholder="Télefono" required>
                <br>
                <select name="country" placeholder="Seleccionar País" required>
                    <option value="" disabled selected>Seleccionar País</option>
                    <option value="arg">Argentina</option>
                    <option value="par">Paraguay</option>
                    <option value="chi">Chile</option>
                    <option value="bol">Bolivia</option>
                    <option value="per">Perú</option>
                    <option value="uru">Uruguay</option>
                </select>
                <br>
                <input type="password" name="password" placeholder="Ingrese Una Contraseña" required>
                <br>
                <input type="password" name="password_repeat" placeholder="Repetir Contraseña" required>
                <br>
                <br>
                <button type="submit">Registrarme</button>
                <br>
                <br>
                <br>
            </form>
            <a href="../<?php echo APP_URL?>login_email.php">
                <p class="estas">¿Ya Estás Registrado?</p>
            </a>
            <br>
        </main>
    </div>
    <br><br><br><br>
</main>
