<body id="change_password">
    <div class="container">
        <div>
            <h1>Cambiar contraseña</h1>
            <p>Crea una nueva contraseña. Debe tener al menos 8 caracteres, incluyendo una mayúscula, una minúscula y un número.</p>
            <form>
                <input type="password" id="old_password" name="old_password" placeholder="Contraseña anterior" required>
                <input type="password" id="new_password" name="new_password" placeholder="Contraseña nueva" required>
                <input type="password" id="repeat_password" name="repeat_password" placeholder="Repetir contraseña" required>
                <button type="submit">Cambiar contraseña</button>
                <button type="button" onclick="history.back()">Volver</button> <!-- Cambié a button de tipo button para no enviar el formulario -->
            </form>
        </div>
    </div>
</body>