<body id="register">
    <div class="eventoxpress">
        <header>
            <h1>Regístrate</h1>
            <p>Registra tu cuenta en Eventoxpress y disfruta de tus eventos favoritos.</p>
        </header>
        <main class="registrate">
            <form>
                <label for="fullname">Nombre Completo</label>
                <input type="text" id="fullname" name="fullname" required>
                <br>
                <label for="username">Nombre de Usuario</label>
                <input type="text" id="username" name="username" required>
                <br>
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" required>
                <br>
                <label for="dni">DNI</label>
                <input type="text" id="dni" name="dni" required>
                <br>
                <label for="birthdate">Fecha de Nacimiento</label>
                <input type="date" id="birthdate" name="birthdate" required>
                <br>
                <label for="gender">Género</label>
                <select id="gender" name="gender" required>
                    <option value="" disabled selected>Género</option>
                    <option value="masc">Masculino</option>
                    <option value="fem">Femenino</option>
                    <option value="otr">Otro</option>
                    <option value="pref">Prefiero No Decirlo</option>
                </select>
                <br>
                <label for="phone">Teléfono</label>
                <input type="tel" id="phone" name="phone" required>
                <br>
                <label for="country">Seleccionar País</label>
                <select id="country" name="country" required>
                    <option value="" disabled selected>Seleccionar País</option>
                    <option value="arg">Argentina</option>
                    <option value="par">Paraguay</option>
                    <option value="chi">Chile</option>
                    <option value="bol">Bolivia</option>
                    <option value="per">Perú</option>
                    <option value="uru">Uruguay</option>
                </select>
                <br>
                <label for="password">Ingrese Una Contraseña</label>
                <input type="password" id="password" name="password" required>
                <br>
                <label for="password_repeat">Repetir Contraseña</label>
                <input type="password" id="password_repeat" name="password_repeat" required>
                <br>
                <button type="submit">Registrarme</button>
            </form>
            <a href="../<?php echo APP_URL?>login.php">
                <p class="estas">¿Ya Estás Registrado?</p>
            </a>
        </main>
    </div>
    <br><br><br><br>
</body>