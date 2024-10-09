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
    <footer class="everything">
        <div class="group-1">
            <div class="box">
                 <figure>
                     <a href="#">
                        <img src="views/img/icon.png" alt="icon" width="365">
                    </a>
                </figure>
            </div>
            <div class="box">
                <p>Eleginos para poder tener la mejor experiencia en <br> lugar de tus sueños.</p>
            </div>
            <div class="fb">
                <a href="#">
                    <img src="views/img/icon-facebook.png" alt="fb">
                </a>
            </div>
            <div class="tw">
                <a href="#">
                   <img src="views/img/icn-twitter.png" alt="tw">
                </a>
            </div>
            <div class="ig">
                <a href="#">
                    <img src="views/img/dashicons--instagram.png" alt="ig">
                </a>
            </div>
            <div class="inf">
                <ul>
                    <a href="#" class="inf-2">Conócenos</a>
                    <br>
                    <a href="#" class="inf-2">Desarrolladores</a>
                    <br>
                    <a href="#" class="inf-2">Contacto</a>
                    <br>
                    <a href="#" class="inf-2">Términos y Política de Privacidad</a>
                </ul>
            </div>
                <!-- Footer content -->     

            <div class="subscribe">
                    <p>Suscribite para recibir novedades, descuentos y adelantos.</p>
            </div>
            <div class="email">
                <input type="email" placeholder="Ingresar Email">
            </div>
            <!-- <div class="btn-subscribe">
                <button style="width: 115px; background-color: #fff; color: #000; height: 40px;
                font-size: 14px; font-weight: bold; border-radius: 8px;">SUBSCRIBE</button>
            </div> -->
            <div class="rights">
                <p style="font-size:14px">© 2024 Todos los derechos reservados: EventoXpress®</p>
            </div>
         </div>
        

    </footer>

</html>