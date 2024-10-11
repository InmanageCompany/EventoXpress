<body id="form_eventP">
  <div class="container">
    <main>
      <div class="form-left">
        <!-- Cuadrado grande para la información -->
        <form>
          <h2 class="sub-title">Crea tu evento presencial</h2>

          <div class="movemove">
            <h3>Ingrese los Datos de Tu Evento</h3>
            <div class="fila1">
              <div class="form-group">
                <label for="country-destination">País Destino:</label><br>
                <select id="country-destination" name="country-destination">
                  <option value="" disabled selected>Elija un país</option>
                  <option value="argentina">Argentina</option>
                  <option value="venezuela">Venezuela</option>
                  <option value="uruguay">Uruguay</option>
                </select>
              </div>

              <div class="form-group">
                <label for="event-type">Tipo de Evento:</label><br>
                <select id="event-type" name="event-type">
                  <option value="" disabled selected>Elija un tipo de evento</option>
                  <option value="publico">Público</option>
                  <option value="privado">Privado</option>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label for="mayor-edad">Este Evento Es Para Personas Mayores De Edad:</label><br>
              <select id="mayor-edad" name="mayor-edad">
                <option value="" disabled selected>Seleccione una opción</option>
                <option value="si">Sí</option>
                <option value="no">No</option>
              </select>
            </div>

            <label for="nombre-evento">Nombre Del Evento:</label><br>
            <input type="text" id="nombre-evento" name="nombre-evento" placeholder="Escribí Acá el nombre De Tu Evento"><br><br>

            <label for="categorias-evento">Escribe La Categoria Del Evento:</label><br>
            <input type="text" id="categorias-evento" name="categorias-evento" placeholder="Escribí Hasta 3 Categorías"><br><br>

            <label for="descripcion-evento">Descripción Del Evento:</label><br>
            <textarea id="descripcion-evento" name="descripcion-evento" rows="10" placeholder="Descripción..."></textarea><br><br>

            <div class="form-group">
              <label for="fecha-inicio">Fecha y Hora De Inicio De Tu Evento:</label><br>
              <input type="date" id="fecha-inicio" name="fecha-inicio">
              <input type="time" id="hora-inicio" name="hora-inicio"><br><br>
            </div>

            <div class="form-group">
              <label for="fecha-fin">Fecha y Hora De Finalización De Tu Evento:</label><br>
              <input type="date" id="fecha-fin" name="fecha-fin">
              <input type="time" id="hora-fin" name="hora-fin"><br><br>
            </div>

            <div class="form-group">
              <label for="entradas-disponibles">Ingresa El Número De Entradas Disponibles:</label><br>
              <input type="number" id="entradas-disponibles" name="entradas-disponibles" min="0" placeholder="Número de entradas"><br><br>
            </div>

            <div class="fila11">
              <div class="form-group">
                <label for="vip-platinum">VIP Platinum:</label>
                <select id="vip-platinum" name="vip-platinum">
                  <option value="0">0</option>
                  <option value="10">10</option>
                  <option value="20">20</option>
                </select>
              </div>

              <div class="form-group">
                <label for="premium">Premium:</label>
                <select id="premium" name="premium">
                  <option value="0">0</option>
                  <option value="10">10</option>
                  <option value="20">20</option>
                </select>
              </div>

              <div class="form-group">
                <label for="general">General:</label>
                <select id="general" name="general">
                  <option value="0">0</option>
                  <option value="10">10</option>
                  <option value="20">20</option>
                </select>
              </div>
            </div>
          </div>
          <br>

          <div class="buttons">
            <button type="button">Cancelar</button>
            <button type="submit">Crear</button>
          </div>
        </form>
      </div>
    </main>
    <aside>
      <div class="form-right">
        <div class="image-upload">
          <p>Inserte una imagen:</p>
          <input type="file" id="image" name="image">
        </div>
      </div>
    </aside>
  </div>
</body>