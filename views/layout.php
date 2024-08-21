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
          <p class="logo"><img src=""> EVENTOXPRESS </p>
          <div class="search-conteinar"> 
            <input type="text" placeholder="buscar lugares">
            <button class="search-button">
             🔍
           </button>
          </div>
      <!-- Menú de texto "..." -->
          <div class="menu-icon" onclick="toggleMenu()">
          <img src="<?php echo '/views/img/menu-icon.jpg'; ?>" alt="MENÜ">
          </div>

          <script>       
           document.addEventListener('click', function(event) {
            const menu = document.querySelector('.dropdown-menu');
            const menuIcon = document.querySelector('.menu-icon');

            // Verifica si el clic ocurrió dentro del menú o en el ícono del menú
            if (!menu.contains(event.target) && !menuIcon.contains(event.target)) {
              menu.style.display = 'none'; // Cierra el menú si se hace clic fuera
            }
            });

          function toggleMenu() {
            const menu = document.querySelector('.dropdown-menu');
            menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
          }

        
          </script>
          <!-- Menú desplegable -->
          <div class="dropdown-menu">
            <a href="#">Cargar Evento</a>
            <a href="#">Presenciar</a>
            <a href="#">Streaming</a>
            <a href="#">Boleterías</a>
          </div>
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