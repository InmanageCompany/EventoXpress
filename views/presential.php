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
        <div class="event-container">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <a href="<?php echo APP_URL ?>../register.php">
                        <div class="presential-event-card">
                          <img class="presential-event-image" src="views/img/uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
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
                <?php endwhile; ?>
            <?php else: ?>
                <p>No hay eventos disponibles.</p>
            <?php endif; ?>
        </div>

        <?php
        $conn->close();
        ?>
    </div>

    <div class="presential-button-container">
        <button>Ver Más Eventos</button>
    </div>
</main>
