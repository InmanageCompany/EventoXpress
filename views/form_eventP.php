<main id="form_eventP">
  <div class="container">
    <main>
      <div class="form-left">
        <!-- Cuadrado grande para la información -->
        <form>
          <h2 class="sub-title">Crea tu evento presencial</h2>

          <div class="movemove">
            <h3>Ingresa los datos de tu evento</h3>
            <div class="fila1">
              <div class="form-group">
                <label for="country-destination">País Destino:</label><br>
                <select id="country-destination" name="country-destination">
                  <option value="" disabled selected>Elija un país</option>
                  <?php
                    foreach ($countries as $country) {
                        echo "<option value='" . $country['id'] . "'>" . $country['country_name'] . "</option>";
                    }
                  ?>
                </select>
              </div>

              <div class="form-group">
                <label for="event-type">Tipo de Evento:</label><br>
                <select id="event-type" name="event-type">
                  <option value="" disabled selected>Elija un tipo de evento</option>
                  <?php
                    foreach ($types as $type) {
                        echo "<option value='" . $type['id'] . "'>" . $type['name'] . "</option>";
                    }
                  ?>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label for="age-restriction">Este evento es para personas mayores de edad:</label><br>
              <select id="age-restriction" name="age-restriction">
                <option value="" disabled selected>Seleccione...</option>
                <option value="Si">Sí</option>
                <option value="No">No</option>
              </select>
            </div>

            <label for="event-name">Nombre del Evento:</label><br>
            <input type="text" id="event-name" name="event-name" placeholder="Escriba aquí el nombre de su evento" required>
            <br><br>
            <label for="event-category">Escribe la categoría del evento:</label><br>
            <input type="text" id="event-category" name="event-category" placeholder="Escriba hasta 3 categorías">
            <br><br>
            <label for="event-description">Descripción del Evento:</label>
            <textarea id="event-description" name="event-description" rows="10" placeholder="Descripción..." required></textarea>

            <br><br>
            <div class="form-group">
              <label for="event-start">Fecha y Hora de Inicio del Evento:</label><br>
              <input type="date" id="event-start-date" name="event-start-date" required>
              <input type="time" id="event-start-time" name="event-start-time" required>
            </div>

            <div class="form-group">
              <label for="event-end">Fecha y Hora de Finalización del Evento:</label><br>
              <input type="date" id="event-end-date" name="event-end-date" required>
              <input type="time" id="event-end-time" name="event-end-time" required>
            </div>
            <br>
            <div class="fila1">
              <div class="form-group">
                <label for="province">Provincia:</label><br>
                <select id="province" name="province">
                  <option value="" disabled selected>Seleccionar</option>
                  <option value="chubut">Chubut</option>
                  <option value="rio-negro">Río Negro</option>
                  <option value="mendoza">Mendoza</option>
                </select>
              </div>

              <div class="form-group">
                <label for="locality">Localidad:</label><br>
                <select id="locality" name="locality">
                  <option value="" disabled selected>Seleccionar</option>
                  <option value="montevideo">Montevideo</option>
                  <option value="cañuelas">Cañuelas</option>
                </select>
              </div>
            </div>

            <br>
            <label for="address">Dirección:</label><br>
            <input type="text" id="address" name="address" placeholder="Escriba la dirección aquí" required>

            <br><br>
            <div class="form-group">
              <label for="available-tickets">Número de Entradas Disponibles:</label>
              <br>
              <input type="number" id="available-tickets" name="available-tickets" min="1" placeholder="Ingrese la cantidad" required>
            </div>

            <br><br>
            <!-- fila11-->
            <div class="fila11">
              <div class="form-group">
                <label for="vip-tickets">VIP Platinum:</label>
                <input type="number" id="vip-tickets" name="vip-tickets" min="0" value="0" placeholder="0">
              </div>

              <div class="form-group">
                <label for="premium-tickets">Premium:</label>
                <input type="number" id="premium-tickets" name="premium-tickets" min="0" value="0" placeholder="0">
              </div>

              <div class="form-group">
                <label for="general-tickets">General:</label>
                <input type="number" id="general-tickets" name="general-tickets" min="0" value="0" placeholder="0">
              </div>
            </div>
          </div>
        </form>
      </div>
    </main>
    <aside>
      <!-- Cuadrado pequeño para la imagen y botones -->
      <div class="form-right">
        <div class="image-upload">
          <p>Inserte una imagen:</p>
          <input type="file" id="image" name="image" required>
        </div>

        <br>
      </div>
      <div class="buttons">
        <button type="button">Cancelar</button> <br>
        <button type="submit" form="eventForm">Crear</button>
      </div>
    </aside>
  </div>
  <!--
  <script>
      // JavaScript para manejar la selección de provincia
      document.addEventListener('DOMContentLoaded', function() {
          const selectElement = document.getElementById('province');

          selectElement.addEventListener('change', function() {
              // Aquí se actualiza el valor seleccionado en la casilla
              // Si se requiere alguna acción adicional, se puede agregar aquí
              console.log('Provincia seleccionada:', this.value);
          });
      });
  </script>
  -->
    </main>