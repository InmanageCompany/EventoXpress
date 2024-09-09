<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
    <link rel="icon" type="image/x-icon" href="path/to/favicon.ico" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br><br>

</header>
 
  <div class="container">
        <main>
            <div class="form-left">
                <!-- Cuadrado grande para la información -->
                <form >  
                    <h3 class="sub-title">Crea tu evento presencial</h3>
                    <h4>ingrese Los Datos De Tu Evento </h4><br>
                    
                 <div class="form-group">
                    <label for="country-destination">País Destino:</label>
                    <select id="country-destination" name="country-destination">
                        <option value="" disabled selected>Elija un país</option>
                        <option value="country1">Argentina</option>
                        <option value="country2">Venezuela</option>
                        <option value="country3">Uruguay</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="event-type">Tipo de Evento:</label>
                    <select id="event-type" name="event-type">
                        <option value="" disabled selected>Elija un tipo de evento</option>
                        <option value="event1">Público</option>
                        <option value="event2">Privado</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="event-type">Este Evento Es Para Personas Mayores DeEddad:</label>
                    <select id="event-type" name="event-type">
                        <option value="" disabled selected>...</option>
                        <option value="event1">si</option>
                        <option value="event2">nao pringao</option>
                    </select>
                </div>
                 
                    <!--  N-E -->
                      <label for="destination">Nombre Del Evento:</label>
                    <input type="text" id="destination" name="destination" placeholder="Escribí Acá el nombre De Tu Evento">
                    <br><!-- C-E--><br>
                    <label for="destination">Escribe La Categoria Del Evento</label>
                    <input type="text" id="destination" name="destination" placeholder="Escribí Hasta 3 Categorias">
                    <br><br>
                    <label for="info">Descripcion Del Evento</label>
                    <textarea id="info" name="info" rows="10" placeholder="descripcion..."></textarea>
                  <!--  N-E --><br><br>
                  <label for="destination">Nombre Del Evento:</label>
                    <input type="text" id="destination" name="destination" placeholder="Escribí Acá el nombre De Tu Evento">
                     <!-- C-E--><br><br>
                    <label for="destination">Escribe La Categoria Del Evento</label>
                    <input type="" id="destination" name="destination" placeholder="Escribí Hasta 3 Categorias">
                    <br><br>

                    <label for="province">Provincia:</label>
                    <select id="province" name="province">
                        <option value="" disabled selected>Seleccionar una provincia</option>
                        <option value="provincia1">Provincia 1</option>
                        <option value="provincia2">Provincia 2</option>
                        <option value="provincia3">Provincia 3</option>
                    
                    </select>
                     <!-- C-E--><br><br>
                    <label for="destination">Escribe La Categoria Del Evento</label>
                    <input type="text" id="destination" name="destination" placeholder="Escribí Hasta 3 Categorias">
                      <!--  N-E --><br><br>
                     <label for="destination">Nombre Del Evento:</label>
                    <input type="text" id="destination" name="destination" placeholder="Escribí Acá el nombre De Tu Evento">
                     <!-- C-E--><br><br>
                    <label for="destination">Escribe La Categoria Del Evento</label>
                    <input type="text" id="destination" name="destination" placeholder="Escribí Hasta 3 Categorias">


                </form>
            </div>


        </main>
        <aside>
            <!-- Cuadrado pequeño para la imagen y botones -->
            <div class="form-right">
              
                <div class="image-upload">
                    <p>Inserte una imagen:</p>
                    <input type="file" id="image" name="image">
                </div>
                
                <br>
            
               
            </div> 
            <div class="buttons">
                    <button type="button">Cancelar</button> <br>
                    <button type="button">crear</button>
                </div>
        </aside>
    </div>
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
</body>
</html>