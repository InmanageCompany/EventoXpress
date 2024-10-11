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
                <a class="logo" href="<?php echo APP_URL ?>../index.php">EVENTOXPRESS</a>

                <!-- Menu dentro del nav -->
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

    <main class="container">
        <?php include_once "views/" . ('../' . ($view ?? "home.php")); ?>
    </main>

    <footer class="everything">
        <!-- Contenido del footer -->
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
    </script>
</body>

</html>