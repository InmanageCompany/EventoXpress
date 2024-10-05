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
        <p>© 2024 Todos los derechos reservados: EventoXpress®</p>
    </footer>
</body>

</html>