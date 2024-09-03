<?php
require_once __DIR__ . '/../config.php'; // Ajusta la ruta según la ubicación de config.php
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <link rel="icon" type="image/x-icon" href="" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/java.js"></script>
</head>

<body>
    <header>
        <div class="container">
            <nav>
                <p class="logo">EVENTOXPRESS</p>
                <!-- logo> <a id="imglogo" href="#page-top"><img src="assets/img/OIG.GvTDE.jpg" alt="..." /></a> -->
                <a href="<?php echo APP_URL; ?>/views/registro.php">Cargar evento</a>
                <div class="dropdown">
                    <img src="#" alt="Button_img" class="dropbtn">
                    <div class="dropdown-content">
                        <a href="#">Presencial</a>
                        <a href="#">Streaming</a>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <div id="contenidoprincipal">
        <?php include_once __DIR__ . '/' . ($view ?? 'home.php'); ?>
    </div>

    <footer class="ayuda">
        <img src="assets/logop.png" alt="logop" width="65" height="65">
        <h2 class="eventoxpress">EVENTOXPRESS</h2>

        <p class="oracion">Eleginos para poder tener la mejor experiencia en <br> el lugar de tus sueños.</p>

        <div class="social">
            <a href="#" style="color: #fff; text-decoration: none;">FB</a>
            <a href="#" class="social2">TW</a>
            <a href="#" class="social2">IG</a>
        </div>

        <div class="info">
            <ul>
                <li><a href="#" class="info2">Conócenos</a></li>
                <li><a href="#" class="info2">Desarrolladores</a></li>
                <li><a href="#" class="info2">Contacto</a></li>
                <li><a href="#" class="info2">Términos y Política de Privacidad</a></li>
            </ul>
        </div>

        <div class="suscripcion">
            <p>Suscribite para recibir novedades, descuentos y adelantos.</p>
            <div class="suscribite">
                <input type="email" placeholder="Ingresar Email">
                <button>SUBSCRIBE</button>
            </div>
        </div>

        <div class="priv">
            <p>© 2024 Todos los derechos reservados: EventoXpress®</p>
        </div>
    </footer>

</body>

</html>