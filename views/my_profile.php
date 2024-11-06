<main id="profile">
    <div class="container">
        <div class="agrupbutton">
        <form action="">
            <button type="submit" id="buttagrup">Mi perfil</button>
        </form>

        <form action="">
            <button type="submit" id="buttagrup2">Mis eventos</button>
        </form>

        <form action="">
            <button type="submit" id="buttagrup3">Favoritos</button>
        </form>

        <form action="<?php echo APP_URL ?>../log_out.php">
            <button type="submit" id="buttagrup4">Cerrar sesion</button>
        </form>

        <form>
            <button onclick="history.back()" type="button" id="buttagrup5">Volver</button>
        </form>
        </div>

        <div class="profile-info">
            <div class="image_profile">
               <img src="<?php echo APP_URL ?>../views/img/foto-de-perfil.png" alt="perfil" class="profile">
               <form action="<?php echo APP_URL ?>../form_eventP.php">
                    <button type="submit" class="buttprofile">Editar perfil</button>
               </form>
            </div>
            <h1>Mi perfil</h1>
            <h2>Joestar</h2>
            <div class="posbarra">
                <hr class="barra">
            </div>
            <p class="feature">Nombre:</p>
            <p>Jose Dio</p>
            <p class="feature">Apellido:</p>
            <p>Joestar</p>
            <p class="feature">E-mail:</p>
            <p>PepeJoestar1880@gmail.com</p>
            <p class="feature">Contraseña:</p>
            <p>***********</p>
            <div class="agrupp_p">
              <p class="feature">Genero:</p>
              <p>Masculino</p>
              <p class="feature">DNI:</p>
              <p>45697868</p>
            </div>
             <p class="feature">Fecha de nacimiento:</p>
             <p>04-04-1866</p>
            <div class="agrupp_p">
              <p class="feature">Telefono:</p>
              <p>11-5269-2750</p>
              <p class="feature">Edad:</p>
              <p>22</p>
            </div>
        </div>
    </div>
    <br><br><br><br>
</main>