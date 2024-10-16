<main id="log_out">
    <section id="logout">
        <div class="container">
            <header>
                <h2>Cerrar Sesión</h2>
            </header>
            <main id="textlogout">
                <p>¿Está seguro que quiere cerrar sesión?</p>
            </main>
            <br>
            <br>
            <div class="button-container">
                <form action="<?php echo APP_URL ?>../index.php">
                    <!-- Botón para confirmar el cierre de sesión -->
                    <button class="confirmation" id="confirm-logout" aria-label="Confirmar cierre de sesión">Sí, estoy seguro</button>
                    <br>
                    <br>
                    <!-- Botón para cancelar el cierre de sesión -->
                    <button type="button" onclick="history.back()" class="confirmation" id="cancel-logout" aria-label="Cancelar cierre de sesión">No, gracias</button>
                </form>
            </div>
            <br>
        </div>
    </section>
    <br>
    <br>
    <br>
</main>

