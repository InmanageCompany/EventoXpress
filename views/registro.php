<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Eventoxpress</title>

    <link rel="icon" type="image/x-icon" href="path/to/favicon.ico" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="eventoxpress">
        <div class="registrate">
            <h1>Regístrate</h1>
            <p>Registra tu cuenta en Eventoxpress y disfruta de tus eventos favoritos.</p>
            <form>
                <input type="text" placeholder="Nombre Completo" required>
                <br>
                <input type="text" placeholder="Nombre de Usuario" required>
                <br>
                <input type="email" placeholder="Correo Electrónico" required>
                <br>
                <input type="text" placeholder="DNI" required>
                <br>
                <input type="date" placeholder="Fecha de Nacimiento" required>
                <br>
                <select required>
                    <option value="" disabled selected>Género</option>
                    <option value="masc">Masculino</option>
                    <option value="fem">Femenino</option>
                    <option value="otr">Otro</option>
                    <option value="pref">Prefiero No Decirlo</option>
                </select>
                <br>
                <input type="tel" placeholder="Teléfono" required>
                <br>
                <select required>
                    <option value="" disabled selected>Seleccionar País</option>
                    <option value="arg">Argentina</option>
                    <option value="par">Paraguay</option>
                    <option value="chi">Chile</option>
                    <option value="bol">Bolivia</option>
                    <option value="per">Perú</option>
                    <option value="uru">Uruguay</option>
                </select>
                <br>
                <input type="password" placeholder="Ingrese Una Contraseña" required>
                <br>
                <input type="password" placeholder="Repetir Contraseña" required>
                <br>
                <button type="submit">Registrarme</button>
            </form>
            <p class="estas">¿Ya Estás Registrado?</p>
        </div>
    </div>
    <br><br><br><br>
</body>

</html>