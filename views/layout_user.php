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
                <a class="logo" href="<?php echo APP_URL ?>../home_user.php">EVENTOXPRESS</a>
                <!-- Menu dentro del nav -->
                <div class="dropdown2">
                    <div class="menu-icon" onclick="toggleMenu()">
                        <img src="<?php echo APP_URL ?>../views/img/mingcute--user.png" alt="Usuario" class="dropbtn">
                    </div>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo APP_URL ?>../my_profile.php">Mi Perfil</a></li>
                        <li><a href="<?php echo APP_URL ?>../log_out.php">Cerrar sesión</a></li>
                    </ul>
                </div>

                <div class="dropdown2">
                    <div class="menu-icon" onclick="toggleMenu()">
                        <img src="<?php echo APP_URL ?>../views/img/menu.png" alt="Menú" class="dropbtn">
                    </div>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo APP_URL ?>../presential.php">Presencial</a></li>
                        <li><a href="#">Streaming</a></li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>

    <main id="container">
        <?php include_once "views/" . ('../' . ($view ?? "home_user.php")); ?>
    </main>

    <footer class="grid-footer">
        <div id="column1">
            <div style="display: flex; align-items: center; margin-left: 7.5%; width: 390px;">
                <img src="views/img/logop.png" alt="Logo de EventoXpress" width="65" height="65" style="margin-rigth: 6px">  
                <p id="EveXpr" style="margin-left: 6px; font-size:40px;">EVENTOXPRESS</p>
            </div>
            <p class="oracion">Elíjanos para poder tener la mejor experiencia en <br> el lugar de tus sueños.</p>
            <div class="social">
                <img src="<?php echo APP_URL ?>../views/icons/facebook.svg"></img>
                <img src="<?php echo APP_URL ?>../views/icons/twitterX.svg"></img>
                <img src="<?php echo APP_URL ?>../views/icons/instagram.svg"></img>
            </div>
        </div>

        <div class="column2">
            <a href="#" class="info2" style="font-size: 16px">Conócenos</a><br>
            <a href="#" class="info2" style="font-size: 16px">Desarrolladores</a><br>
            <a href="#" class="info2" style="font-size: 16px">Contacto</a><br>
            <a href="#" class="info2" style="font-size: 16px">Términos y Política de Privacidad</a><br>
        </div>

        <div class="column3">
            <p class="p2" style="font-weight:bold; font-size: 16px">Suscríbete para recibir novedades, descuentos y adelantos.</p> <br>
            <div class="suscribite">
                <input type="email" placeholder="Ingresar Email" aria-label="Correo electrónico para suscripción">
                <button id="btn-subscribe" type="button">SUSCRIBITE</button>
            </div>
            <p style="font-size: 16px">© 2024 Todos los derechos reservados: EventoXpress®</p>
        </div>
    </footer>

    <!-- Script para manejar el menú desplegable -->
    <script>
        function toggleMenu() {
            const menu = document.querySelector('.dropdown-menu');
            menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
        }

        document.addEventListener('click', function(event) {
            const menu = document.querySelector('.dropdown-menu');
            const menuIcon = document.querySelector('.menu-icon');

            // Cierra el menú si se hace clic fuera de él
            if (!menu.contains(event.target) && !menuIcon.contains(event.target)) {
                menu.style.display = 'none';
            }
        });


        // Seleccionar el elemento con la clase "eventoxpress"
        const eventoxpressElement = document.querySelector('#EveXpr');

        // Agregar evento de clic
        eventoxpressElement.addEventListener('click', function() {
            // Función para desplazarse hacia arriba con suavidad
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>
</body>
</html>
