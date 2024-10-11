<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVENTOXPRESS</title>

    <link rel="icon" type="image/x-icon" href="<?php echo APP_URL ?>../views/img/logop.png" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo APP_URL ?>../views/css/style.css">
</head>

<body>
    <header>
        <div class="container">
            <nav>
                <p class="logo"><img src="" alt="Logo de EventoXpress"> EVENTOXPRESS </p>
            
                <div class="drop-down1">
                    <div class="menu-icon" onclick="toggleMenu()">
                        <img src="<?php echo 'views/img/menu.png'; ?>" alt="Abrir menú">
                    </div>
                    
                    <div class="dropdown-menu">
                        <a href="../<?php echo APP_URL?>presential.php">Presencial</a>
                        <a href="../<?php echo APP_URL?>streaming.php">Streaming</a>
                    </div>
                </div>    
            </nav>
        </div>
    </header>

    <main class="container">
        <?php include_once "views/" . ('../' . ($view ?? "home.php")); ?>
    </main>

    <footer class="everything">
        <div class="group-1">
            <div class="box">
                <figure>
                    <a href="#">
                        <img src="views/img/icon.png" alt="Icono de EventoXpress" width="365">
                    </a>
                </figure>
            </div>
            <div class="box">
                <p>Elíjanos para poder tener la mejor experiencia en <br> el lugar de tus sueños.</p>
            </div>
            <div class="social-icons">
                <a href="#" aria-label="Facebook">
                    <img src="views/img/icon-facebook.png" alt="Facebook">
                </a>
                <a href="#" aria-label="Twitter">
                    <img src="views/img/icn-twitter.png" alt="Twitter">
                </a>
                <a href="#" aria-label="Instagram">
                    <img src="views/img/dashicons--instagram.png" alt="Instagram">
                </a>
            </div>
            <div class="inf">
                <ul>
                    <li><a href="#" class="inf-2">Conócenos</a></li>
                    <li><a href="#" class="inf-2">Desarrolladores</a></li>
                    <li><a href="#" class="inf-2">Contacto</a></li>
                    <li><a href="#" class="inf-2">Términos y Política de Privacidad</a></li>
                </ul>
            </div>
            <div class="subscribe">
                <p>Suscríbete para recibir novedades, descuentos y adelantos.</p>
                <div class="email">
                    <input type="email" placeholder="Ingresar Email" aria-label="Correo electrónico para suscripción">
                    <button type="button">SUBSCRIBE</button>
                </div>
            </div>
            <div class="rights">
                <p style="font-size:14px">© 2024 Todos los derechos reservados: EventoXpress®</p>
            </div>
         </div>
    </footer>

    <script>
        document.addEventListener('click', function(event) {
            const menu = document.querySelector('.dropdown-menu');
            const menuIcon = document.querySelector('.menu-icon');

            if (!menu.contains(event.target) && !menuIcon.contains(event.target)) {
                menu.style.display = 'none'; 
            }
        });

        function toggleMenu() {
            const menu = document.querySelector('.dropdown-menu');
            menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
        }
    </script>
</body>
</html>