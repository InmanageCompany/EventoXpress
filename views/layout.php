<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVENTXPRESS</title>

    <link rel="icon" type="image/x-icon" href="<?php echo APP_URL ?>../views/img/logop.png" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo APP_URL ?>../views/css/style.css">
    <script src="<?php echo APP_URL ?>../views/js/java.js"></script>
</head>

<body>
    <header>
        <div class="container">
          

            <nav>
                <p class="logo"><img src=""> EVENTOXPRESS </p>
            
            <!-- Menú de texto "..." -->
                <div class="drop-down1">
                    <div class="menu-icon" onclick="toggleMenu()">
                    <img src="<?php echo 'views/img/menu.png'; ?>" alt="Menú">
                    </div>
            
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
                    <!-- Menú desplegable -->
                    <div class="dropdown-menu">
                        <a href="<?php echo APP_URL?> ../presential.php">Presencial</a>
                        <a href="<?php echo APP_URL?> ../streaming.php">Streaming</a>
                    </div>
                </div>    
                </nav>
            
        </div>
    </header>

    <div id="container">
        <?php include_once "views/" . ('../' . ($view ?? "home.php")); ?>
    </div>

   
</body> 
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