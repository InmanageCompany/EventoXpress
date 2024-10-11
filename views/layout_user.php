<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <link rel="icon" type="image/x-icon" href="<?php echo APP_URL ?>../views/img/logop.png" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo APP_URL ?>../views/css/style.css">
</head>

<body>
    <header>
        <div class="container">
            <nav>
                <p class="logo">EVENTOXPRESS</p>
                <a class="se" href="<?php echo APP_URL ?>../">Cargar evento</a>
                <div class="dropdown">
                    <img src="<?php echo APP_URL ?>../views/img/mingcute--user.png" alt="Usuario" class="dropbtn">
                    <div class="dropdown-content">
                        <a href="#">Mi Perfil</a>
                        <a href="#">Cerrar sesión</a>
                    </div>
                </div>
                
                <div class="dropdown1">
                    <img src="<?php echo APP_URL ?>../views/img/menu.png" alt="Menú" class="dropbtn">
                    <div class="dropdown-content">
                        <a href="#">Presencial</a>
                        <a href="#">Streaming</a>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <main id="container">
        <?php include_once "views/" . ('../' . ($view ?? "home_user.php")); ?>
    </main>

    <footer class="ayuda">
        <img src="views/img/logop.png" alt="Logo de EventoXpress" width="65" height="65">  
        <h2 class="eventoxpress">EVENTOXPRESS</h2>
        <p class="oracion">Elíjanos para poder tener la mejor experiencia en <br> el lugar de tus sueños.</p>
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
            <p>Suscríbete para recibir novedades, descuentos y adelantos.</p>
            <div class="suscribite">
                <input type="email" placeholder="Ingresar Email" aria-label="Correo electrónico para suscripción">
                <button type="button">SUBSCRIBE</button>
            </div>
        </div>

        <div class="priv">
            <p>© 2024 Todos los derechos reservados: EventoXpress®</p>
        </div>
    </footer>

    <script src="<?php echo APP_URL ?>../views/js/java.js"></script>
</body>

</html>