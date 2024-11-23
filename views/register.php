<main id="register">
    <div class="eventoxpress">
        <header>
            <h1>Regístrate</h1>
            <p>Registra tu cuenta en Eventoxpress y disfruta de tus <br> eventos favoritos.</p>
            <br>
            <br>
                <?php 	
                error_reporting(0);
                $Mensaje = $_GET['error'];
                echo $Mensaje;
                ?>
        </header>
        <main class="registrate">
            <form action="<?php echo APP_URL ?>../driver_registro.php" method="POST">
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
                    <?php
                    foreach ($genders as $gender) {
                        echo "<option value='" . $gender['id'] . "'>" . $gender['gender_name'] . "</option>";
                    }
                    ?>
                </select>
                <br>
                <input type="tel" name="phone" placeholder="Télefono" required>
                <br>
                <select name="country" placeholder="Seleccionar País" required>
                    <option value="" disabled selected>Seleccionar País</option>
                    <?php
                    foreach ($countries as $country) {
                        echo "<option value='" . $country['id'] . "'>" . $country['country_name'] . "</option>";
                    }
                    ?>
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
            <a href="../<?php echo APP_URL ?>login_email.php">
                <p class="estas">¿Ya Estás Registrado?</p>
            </a>
            <br>
        </main>
    </div>
    <br><br><br><br>
</main>