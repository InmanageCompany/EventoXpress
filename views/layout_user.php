<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <link rel="icon" type="image/x-icon" href="<?php echo APP_URL ?>../views/img/logop.png" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo APP_URL ?>../views/css/style.css">
    <script src="<?php echo APP_URL ?>../views/js/java.js"></script>
</head>

<body>
    <header>
        <div class="container">
            <nav>
                <p class="logo">EVENTOXPRESS</p>
                <a class="se" href="<?php echo APP_URL ?>../">Cargar evento</a>
                 <div class="dropdown">
                   <img src="<?php echo APP_URL ?>../views/img/mingcute--user.png" alt="Button_img" class="dropbtn">
                    <div class="dropdown-content">
                        <a href="#">Mi Perfil</a>
                        <a href="#">Cerrar sesion</a>
                    </div>
                </div>
                
                <div class="dropdown1">
                    <img src="<?php echo APP_URL ?>../views/img/menu.png" alt="Button_img" class="dropbtn">
                    <div class="dropdown-content">
                        <a href="#">Presencial</a>
                        <a href="#">Streaming</a>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <div id="container">
        <?php include_once "views/" . ('../' . ($view ?? "home_user.php")); ?>
    </div>

    <footer class="ayuda">
        <!-- Footer content -->     
            <img src="views/img/logop.png" alt="logop" width="65" height="65">  <h2 class="eventoxpress">EVENTOXPRESS</h2>
        <p class="oracion">Eleginos para poder tener la mejor experiencia en <br> el lugar de tus sueños.</p>
        <div class="social">
            <a href="#" style="color: #fff; text-decoration: none;">FB</a>
            <a href="#" class="social2">TW</a>
            <a href="#" class="social2">IG</a>

            <div class="info">
            <ul>
                <a href="#" class="info2">Conócenos</a>
                <br>
                <a href="#" class="info2">Desarrolladores</a>
                <br>
                <a href="#" class="info2">Contacto</a>
                <br>
                <a href="#" class="info2">Términos y Política de Privacidad</a>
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
</html>