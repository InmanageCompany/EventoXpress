<main id="presential">

    <div class="presential-main-container">
    
    <?php
        // Datos de la DB
        $servidor = "localhost";
        $usuario = "root";
        $clave = "";
        $base = "eventoxpress";
        // Conectar a la base de datos
        $conn = new mysqli($servidor, $usuario, $clave, $base);
        // Verificar conexión
        if ($conn->connect_error) {
            die("Conexión fallida: " . $conn->connect_error);
        }
           
     
        $sql = "SELECT * FROM `venues` WHERE 1"; 
        $result = $conn->query($sql); 
        // Consulta para obtener los eventos y la localidad correspondiente
           $sql = "SELECT v.*, l.locality 
         FROM venues v
         INNER JOIN locations l ON l.id = v.locations_id
         WHERE 1"; // Mostrar todos los eventos
         $result = $conn->query($sql);
        ?>
        <!-- Mostrar las tarjetas de eventos -->
         <?php while($row = $result->fetch_assoc()): ?>
            <div class="event-container">
                <?php if ($result && $result->num_rows > 0): ?>
                
                    <a href="detalle_evento.php?id=<?php echo $row['register.php']; ?>">
                        <div class="presential-event-card">
                          <img class="presential-event-image" src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                            <div class="presential-event-info">
                                <div class="location">
                                    <img src="views/icons/ubicacion.svg">
                                    <p><?php echo $row['locality']; ?></p>
                                </div>
                                <p class="sub-title"><?php echo $row['name']; ?></p>
                                <div class="presential-event-container">
                                    <div class="event-item">
                                        <div class="presential-event-date large-text">
                                            <?php echo date('d', strtotime($row['beginning'])); ?>
                                        </div>
                                        <div class="date-info">
                                            <div><?php echo date('M', strtotime($row['beginning'])); ?></div>
                                            <div><?php echo date('Y', strtotime($row['beginning'])); ?></div>
                                        </div>
                                    </div>
                                    <div class="event-item">
                                        <div class="presential-event-date large-text">
                                            <?php echo date('H', strtotime($row['beginning'])); ?>
                                        </div>
                                        <div class="date-info">
                                            <div><?php echo date('i', strtotime($row['beginning'])); ?></div>
                                            <div>Hrs</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                
            <?php else: ?>
                <p>No hay eventos disponibles.</p>
            <?php endif; ?>
            </div>
        <?php endwhile; ?>
        <?php
        $conn->close();
        ?>
                  
        <!-- Tarjeta 1 --><a href="<?php echo APP_URL ?>../verification_user.php">
        <div class="presential-event-card">
            <img class="presential-event-image" src="<?php echo APP_URL ?>../views/img/showroom.PNG"></img>
           
            <div class="presential-event-info">
                <div class= "location">
                        <img src="<?php echo APP_URL ?>../views/icons/ubicacion.svg"></img>
                        <p>Showroom Palermo</p>
                </div>
                <p class="sub-title">TU SHOWROOM O POP UP STORE EN PALERMO</p>
               <div class="presential-event-container">
                    <div class="event-item">
                        <div class="presential-event-date large-text">05</div>
                        <div class="date-info">
                            <div>Ago</div>
                            <div>2024</div>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="presential-event-date large-text">10</div>
                        <div class="date-info">
                            <div>00</div>
                            <div>Hrs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </a>
        
        <!-- Tarjeta 2-->
         <a href="<?php echo APP_URL ?>../verification_user.php">
        <div class="presential-event-card">
            <img class="presential-event-image" src="<?php echo APP_URL ?>../views/img/bar.PNG"></img>
            <div class="presential-event-info">
                <div class= "location">
                        <img src="<?php echo APP_URL ?>../views/icons/ubicacion.svg"></img>
                        <p>Varias Locaciones</p>
                </div>
                <p class="sub-title">BAR PARA FIESTAS PRIVADAS</p>
               <div class="presential-event-container">
                    <div class="event-item">
                        <div class="presential-event-date large-text">05</div>
                        <div class="date-info">
                            <div>Ago</div>
                            <div>2024</div>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="presential-event-date large-text">11</div>
                        <div class="date-info">
                            <div>00</div>
                            <div>Hrs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div></a>
        <!-- Tarjeta 3 -->
         <a href="<?php echo APP_URL ?>../verification_user.php">
        <div class="presential-event-card">
            <img class="presential-event-image" src="<?php echo APP_URL ?>../views/img/fiesta.PNG"></img>
            <div class="presential-event-info">
                <div class= "location">
                        <img src="<?php echo APP_URL ?>../views/icons/ubicacion.svg"></img>
                        <p>Variasl Locaciones</p>
                </div>
                <p class="sub-title">ORGANIZA FIESTA PARA RECAUDAR FONDOS</p>
               <div class="presential-event-container">
                    <div class="event-item">
                        <div class="presential-event-date large-text">05</div>
                        <div class="date-info">
                            <div>Ago</div>
                            <div>2024</div>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="presential-event-date large-text">13</div>
                        <div class="date-info">
                            <div>00</div>
                            <div>Hrs</div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div></a>
        <a href="<?php echo APP_URL ?>../verification_user.php">
        <!-- Tarjeta 4 -->
        <div class="presential-event-card">
            <img class="presential-event-image" src="<?php echo APP_URL ?>../views/img/salaspriv.PNG"></img>
            <div class="presential-event-info">
                <div class= "location">
                        <img src="<?php echo APP_URL ?>../views/icons/ubicacion.svg"></img>
                        <p>Premium BA</p>
                </div>
                <p class="sub-title">SALAS PRIVADAS DE KARAOKE</p>
               <div class="presential-event-container">
                    <div class="event-item">
                        <div class="presential-event-date large-text">05</div>
                        <div class="date-info">
                            <div>Ago</div>
                            <div>2024</div>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="presential-event-date large-text">14</div>
                        <div class="date-info">
                            <div>00</div>
                            <div>Hrs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div></a>
        <a href="<?php echo APP_URL ?>../verification_user.php"> <!-- Tarjeta 5 -->
        <div class="presential-event-card">
            <img class="presential-event-image" src="<?php echo APP_URL ?>../views/img/winter.PNG"></img>
            <div class="presential-event-info">
                <div class= "location">
                        <img src="<?php echo APP_URL ?>../views/icons/ubicacion.svg"></img>
                        <p>Ufo Point</p>
                </div>
                <p class="sub-title">Lun 5 Ago - Fiesta Del Montañes</p>
               <div class="presential-event-container">
                    <div class="event-item">
                        <div class="presential-event-date large-text">05</div>
                        <div class="date-info">
                            <div>Ago</div>
                            <div>2024</div>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="presential-event-date large-text">17</div>
                        <div class="date-info">
                            <div>00</div>
                            <div>Hrs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </a>
        <a href="<?php echo APP_URL ?>../verification_user.php">
        <!-- Tarjeta 6 -->
        <div class="presential-event-card">
            <img class="presential-event-image" src="<?php echo APP_URL ?>../views/img/tour.PNG"></img>
            <div class="presential-event-info">
                <div class= "location">
                        <img src="<?php echo APP_URL ?>../views/icons/ubicacion.svg"></img>
                        <p>Tour De Bares</p>
                </div>
                <p class="sub-title">TOUR DE BARES Y BOLICHES EN PALERMO</p>
               <div class="presential-event-container">
                    <div class="event-item">
                        <div class="presential-event-date large-text">05</div>
                        <div class="date-info">
                            <div>Ago</div>
                            <div>2024</div>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="presential-event-date large-text">18</div>
                        <div class="date-info">
                            <div>55</div>
                            <div>Hrs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </a>
        <a href="<?php echo APP_URL ?>../verification_user.php">
        <!-- Tarjeta 7 -->
        <div class="presential-event-card">
            <img class="presential-event-image" src="<?php echo APP_URL ?>../views/img/cine.PNG"></img>
            <div class="presential-event-info">
                <div class= "location">
                        <img src="<?php echo APP_URL ?>../views/icons/ubicacion.svg"></img>
                        <p>Post Street Bar</p>
                </div>
                <p class="sub-title">Las Virgenes Suicidas - En POST STREET BAR - PoS</p>
               <div class="presential-event-container">
                    <div class="event-item">
                        <div class="presential-event-date large-text">05</div>
                        <div class="date-info">
                            <div>Ago</div>
                            <div>2024</div>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="presential-event-date large-text">19</div>
                        <div class="date-info">
                            <div>40</div>
                            <div>Hrs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </a>
        <a href="<?php echo APP_URL ?>../verification_user.php">
        <!-- Tarjeta 8 -->
        <div class="presential-event-card">
            <img class="presential-event-image" src="<?php echo APP_URL ?>../views/img/ligia.PNG"></img>
            <div class="presential-event-info">
                <div class= "location">
                        <img src="<?php echo APP_URL ?>../views/icons/ubicacion.svg"></img>
                        <p>Beepop Club</p>
                </div>
                <p class="sub-title">Ligia Pio 05/08/2024</p>
               <div class="presential-event-container">
                    <div class="event-item">
                        <div class="presential-event-date large-text">05</div>
                        <div class="date-info">
                            <div>Ago</div>
                            <div>2024</div>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="presential-event-date large-text">20</div>
                        <div class="date-info">
                            <div>00</div>
                            <div>Hrs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </a>
        <a href="<?php echo APP_URL ?>../verification_user.php">
        <!-- Tarjeta 9 -->
        <div class="presential-event-card">
            <img class="presential-event-image" src="<?php echo APP_URL ?>../views/img/lalaland.PNG"></img>
            <div class="presential-event-info">
                <div class= "location">
                        <img src="<?php echo APP_URL ?>../views/icons/ubicacion.svg"></img>
                        <p>Casa Tempre</p>
                </div>
                <p class="sub-title">Lala Land - En CASA TEMPLE - PoS</p>
               <div class="presential-event-container">
                    <div class="event-item">
                        <div class="presential-event-date large-text">05</div>
                        <div class="date-info">
                            <div>Ago</div>
                            <div>2024</div>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="presential-event-date large-text">20</div>
                        <div class="date-info">
                            <div>00</div>
                            <div>Hrs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </a>
        <a href="<?php echo APP_URL ?>../verification_user.php">
        <!-- Tarjeta 10 -->
        <div class="presential-event-card">
            <img class="presential-event-image" src="<?php echo APP_URL ?>../views/img/proyeccion.PNG"></img>
            <div class="presential-event-info">
                <div class= "location">
                        <img src="<?php echo APP_URL ?>../views/icons/ubicacion.svg"></img>
                        <p>Centro Cultural Armoza</p>
                </div>
                <p class="sub-title">Proyección Final De Temporada House Of The Dragon</p>
               <div class="presential-event-container">
                    <div class="event-item">
                        <div class="presential-event-date large-text">05</div>
                        <div class="date-info">
                            <div>Ago</div>
                            <div>2024</div>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="presential-event-date large-text">20</div>
                        <div class="date-info">
                            <div>00</div>
                            <div>Hrs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </a>
        <a href="<?php echo APP_URL ?>../verification_user.php">
        <!-- Tarjeta 11 -->
        <div class="presential-event-card">
            <img class="presential-event-image" src="<?php echo APP_URL ?>../views/img/salavip.PNG"></img>
            <div class="presential-event-info">
                <div class= "location">
                        <img src="<?php echo APP_URL ?>../views/icons/ubicacion.svg"></img>
                        <p>Centro Cultural Armoza</p>
                </div>
                <p class="sub-title">Sala VIP Cava De Vinos </p>
               <div class="presential-event-container">
                    <div class="event-item">
                        <div class="presential-event-date large-text">05</div>
                        <div class="date-info">
                            <div>Ago</div>
                            <div>2024</div>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="presential-event-date large-text">20</div>
                        <div class="date-info">
                            <div>00</div>
                            <div>Hrs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </a>
        <a href="<?php echo APP_URL ?>../verification_user.php">
        <!-- Tarjeta 12 -->
        <div class="presential-event-card">
            <img class="presential-event-image" src="<?php echo APP_URL ?>../views/img/mesavip.PNG"></img>
            <div class="presential-event-info">
                <div class= "location">
                        <img src="<?php echo APP_URL ?>../views/icons/ubicacion.svg"></img>
                        <p>Centro Cultural Armoza</p>
                </div>
                <p class="sub-title">Mesa VIP Terraza </p>
               <div class="presential-event-container">
                    <div class="event-item">
                        <div class="presential-event-date large-text">05</div>
                        <div class="date-info">
                            <div>Ago</div>
                            <div>2024</div>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="presential-event-date large-text">20</div>
                        <div class="date-info">
                            <div>00</div>
                            <div>Hrs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </a>
        <a href="<?php echo APP_URL ?>../verification_user.php">
        <!-- Tarjeta 13 -->
        <div class="presential-event-card">
            <img class="presential-event-image" src="<?php echo APP_URL ?>../views/img/poetas.PNG"></img>
            <div class="presential-event-info">
                <div class= "location">
                        <img src="<?php echo APP_URL ?>../views/icons/ubicacion.svg"></img>
                        <p>Post Streer Bar</p>
                </div>
                <p class="sub-title">La Sociedad De los Poetas Muertos - En POST STREET BAR - PoS</p>
               <div class="presential-event-container">
                    <div class="event-item">
                        <div class="presential-event-date large-text">05</div>
                        <div class="date-info">
                            <div>Ago</div>
                            <div>2024</div>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="presential-event-date large-text">20</div>
                        <div class="date-info">
                            <div>00</div>
                            <div>Hrs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div></a>
        <a href="<?php echo APP_URL ?>../verification_user.php">
        <!-- Tarjeta 14 -->
        <div class="presential-event-card">
            <img class="presential-event-image" src="<?php echo APP_URL ?>../views/img/florida.PNG"></img>
            <div class="presential-event-info">
                <div class= "location">
                        <img src="<?php echo APP_URL ?>../views/icons/ubicacion.svg"></img>
                        <p>Input</p>
                </div>
                <p class="sub-title">LA FLORIDA || SGALIA & MORE || INPUT(+18) || </p>
               <div class="presential-event-container">
                    <div class="event-item">
                        <div class="presential-event-date large-text">04</div>
                        <div class="date-info">
                            <div>Ago</div>
                            <div>2024</div>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="presential-event-date large-text">23</div>
                        <div class="date-info">
                            <div>00</div>
                            <div>Hrs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div></a>
        <a href="<?php echo APP_URL ?>../verification_user.php">
        <!-- Tarjeta 15 -->
        <div class="presential-event-card">
            <img class="presential-event-image" src="<?php echo APP_URL ?>../views/img/lunes.PNG"></img>
            <div class="presential-event-info">
                <div class= "location">
                        <img src="<?php echo APP_URL ?>../views/icons/ubicacion.svg"></img>
                        <p>Meseum</p>
                </div>
                <p class="sub-title">TERRIBLE LUNES En MUSEUM </p>
               <div class="presential-event-container">
                    <div class="event-item">
                        <div class="presential-event-date large-text">05</div>
                        <div class="date-info">
                            <div>Ago</div>
                            <div>2024</div>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="presential-event-date large-text">23</div>
                        <div class="date-info">
                            <div>55</div>
                            <div>Hrs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div></a>
        <a href="<?php echo APP_URL ?>../verification_user.php">
        <!-- Tarjeta 16 -->
        <div class="presential-event-card">
            <img class="presential-event-image" src="<?php echo APP_URL ?>../views/img/encuentro.PNG"></img>
            <div class="presential-event-info">
                <div class= "location">
                        <img src="<?php echo APP_URL ?>../views/icons/ubicacion.svg"></img>
                        <p>Predio Ferial Parque</p>
                </div>
                <p class="sub-title"h>LEDA - ADORACIÓN EUCARÍSTICA Y BENDICIÓN</p>
               <div class="presential-event-container">
                    <div class="event-item">
                        <div class="presential-event-date large-text">06</div>
                        <div class="date-info">
                            <div>Ago</div>
                            <div>2024</div>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="presential-event-date large-text">08</div>
                        <div class="date-info">
                            <div>00</div>
                            <div>Hrs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div></a>
    </div>
    <div class="presential-button-container">
        <button>Ver Más Eventos</button>
    </div>
</main>
