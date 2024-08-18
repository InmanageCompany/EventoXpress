<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> home </title>

  <link rel="icon" type="image/x-icon" href="" />
  <link rel="stylesheet" href="views/css/style.css">
  <!-- <link rel="stylesheet" href="<?php echo APP_URL ?>views/css/style.css"> -->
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


  <footer>
    <section id="footer">
      <div class="container">
        <div id="fooizq">
          <img src="" alt="" id="logo">
          <h2 id="fooevent"> EVENTOXPRESS </h2>
          <p> eleginos para poder tener la mejor experiencia en el lugar de tus sueños </p>
          <img src="" alt="" class="redes">
          <img src="" alt="" class="redes">
          <img src="" alt="" class="redes">
        </div>

        <div id="foomed">
          <p> Conocenos </p> <br>
          <p> Desarroladores </p> <br>
          <p> Contacto </p> <br>
          <p> Terminos y Politica de Privacidad </p> <br>
        </div>

        <div id="fooder">
          <p id="sub"> Suscribite para recibir novedades, descuentos y adelantos </p>
          <input type="text" value="Ingresar email           Suscribe">
          <p> &copy; 2024 Todos los derechos reservados: EventoXpress®</p>


        </div>
      </div>
    </section>
  </footer>

</body>

</html>