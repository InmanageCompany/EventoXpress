<main id="change_password">
    <div class="container">
        <div class="cover">
            <h1>Cambiar contraseña</h1>
            <p>Crea una nueva contraseña. Debe tener al menos 8 caracteres, incluyendo una mayúscula, una minúscula y un número.</p>
            <form action="<?php echo APP_URL ?>../change_password_cont.php" method="POST">
                <input type="password" id="old_password" name="old_password" placeholder="Contraseña anterior" required>
                <br>
                <input type="password" id="new_password" name="new_password" placeholder="Contraseña nueva" required>
                <br>
                <input type="password" id="repeat_password" name="repeat_password" placeholder="Repetir contraseña" required>
                <br><br>
                <?php 	
                error_reporting(0);
                $Mensaje = $_GET['error'];
                echo $Mensaje;
                ?> <br><br>
                <button type="submit">Cambiar contraseña</button>
                <br><br>
                <button type="button" onclick="history.back()">Volver</button> <!-- Cambié a button de tipo button para no enviar el formulario -->
            </form>
        </div>
    </div>
</main>