<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Home</title>

        <link rel="icon" type="image/x-icon" href="" />
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="<?php echo APP_URL ?>views/css/style.css">
        <script src="<?php echo APP_URL ?>js/java.js"></script>
    </head>

    <body>
        <header>
            <div class="container">
                <nav>
                    <p class="logo">EVENTOXPRESS</p>
                    <a href="<?php echo APP_URL ?>views/registro.php">Cargar evento</a>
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

        <div id="container">
            <!-- Aquí corregimos la inclusión de la vista -->
            <?php
            if (isset($view) && !empty($view)) {
                include_once $view;
            } else {
                echo "<p>Vista no encontrada.</p>";
            }
            ?>
        </div>

        <footer class="ayuda">
            <!-- Footer content -->
            <p>© 2024 Todos los derechos reservados: EventoXpress®</p>
        </footer>
    </body>
</html>