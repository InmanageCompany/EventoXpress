<div class="eventoxpress">
    <div class="registrate">
      <h1>Regístrate</h1>
    <p>Registra tu cuenta en Eventoxpress y disfruta de tus eventos favoritos.</p>
    <form>
      <input type="text" placeholder="Nombre Completo" name="fullname" required>
      <br>
      <input type="text" placeholder="Nombre de Usuario" name="username" required>
      <br>
      <input type="email" placeholder="Correo Electrónico" name="email" required>
      <br>
      <input type="text" placeholder="DNI" name="dni" required>
      <br>
      <input type="date" placeholder="Fecha de Nacimiento" name="birthdate" required>
      <br>
      <select name="gender" required>
        <option value="" disabled selected>Género</option>
        <option value="masc">Masculino</option>
        <option value="fem">Femenino</option>
        <option value="otr">Otro</option>
        <option value="pref">Prefiero No Decirlo</option>
      </select>
      <br>
      <input type="tel" placeholder="Teléfono" name="phone" required>
      <br>
      <select name="country" required>
        <option value="" disabled selected>Seleccionar País</option>
        <option value="arg">Argentina</option>
        <option value="par">Paraguay</option>
        <option value="chi">Chile</option>
        <option value="bol">Bolivia</option>
        <option value="per">Perú</option>
        <option value="uru">Uruguay</option>
      </select>
      <br>
      <input type="password" placeholder="Ingrese Una Contraseña" name="password" required>
      <br>
      <input type="password" placeholder="Repetir Contraseña" name="password_repeat" required>
      <br>
      <button type="submit">Registrarme</button>
    </form>
    <a href="../<?php echo APP_URL?>login.php"><p class="estas">¿Ya Estás Registrado?</p></a>
  </div>
</div>
<br><br><br><br>