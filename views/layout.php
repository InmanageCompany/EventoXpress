<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> home </title>

  <link rel="icon" type="image/x-icon" href="" />
  <!-- <link rel="stylesheet" href="views/css/style.css"> -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo APP_URL ?>views/css/style.css">
</head>

<body>
  <header>
    <div class="container">
      <nav>
        <p class="logo"> EVENTOXPRESS </p>
        <!--logo> <a id="imglogo" href="#page-top"><img src="assets/img/OIG.GvTDE.jpg" alt="..." /></a>-->
        <a href="<?php echo APP_URL ?>events/create.php"> cargar evento</a>
        <a href="#"> p </a>
        <a href="#"> t </a>
      </nav>
    </div>
  </header>

  <section id="hero">
    <div class="container">
      <h1> HACEMOS REALIDAD TU <br> EVENTO SOÑADO</h1>
      <p> Lorem ipsum dolor sit amet consectetur adipisicing elit. Nihil earum sequi quos quis harum ipsam quo fugit illum itaque. Reprehenderit aliquid dolore quam quibusdam voluptatum nemo ex mollitia autem facilis!</p>
      <div id="imgcontainerhero"></div>
      <form action="">
        <button> Registrarse </button>
        <button> Iniciar Sesion</button>
      </form>
    </div>
  </section>

  <div id="contenidoprincipal">
    <?php include_once "views/" . ('../' . ($view ?? "home.php")); ?>
  </div>

  <footer class="ayuda">

        <img src="views/assets/logop.png" alt="logop" width="65" height="65">  <h2 class="eventoxpress">EVENTOXPRESS</h2>

        <p class="oracion">Eleginos para poder tener la mejor experiencia en <br> el lugar de tus sueños.</p>

        <div class="social">
            <a href="#" style="color: #fff; text-decoration: none;">FB</a>
            <a href="#" class="social2">TW</a>
            <a href="#" class="social2">IG</a>

        </div>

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

</body>

</html>