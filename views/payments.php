<body>
    <div class="pagos-container">
        <header class="pagos-header">
            <h1>Comprando</h1>
            <br>
            <p>Registra Tu Cuenta De EventoXpress Y Disfruta De Tus Eventos Favoritos.</p>
            <br>
        </header>

        <section class="pagos-event-info">
            <div class="pagos-event-image">
                <img src="event-image.png" alt="Evento Imagen">
            </div>
            <table class="pagos-event-details">
                <thead>
                    <tr>
                        <th>Evento</th>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Sub Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>TU SHOWROOM O POP UP STORE EN PALERMO</td>
                        <td>VIP Platinum</td>
                        <td>$0</td>
                        <td>0</td>
                        <td>$0</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>Premium</td>
                        <td>$19.000</td>
                        <td>1</td>
                        <td>$19.000</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>General</td>
                        <td>$10.000</td>
                        <td>2</td>
                        <td>$20.000</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section class="pagos-buyer-info">
            <h2>Datos Del Comprador</h2>
            <br>
            <form>
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre">

                <label for="apellido">Apellido</label>
                <input type="text" id="apellido" name="apellido">

                <label for="email">E-Mail</label>
                <input type="email" id="email" name="email">

                <label for="re-email">Repetir E-Mail</label>
                <input type="email" id="re-email" name="re-email">

                <label for="telefono">Teléfono</label>
                <input type="text" id="telefono" name="telefono">

                <label for="dni">DNI</label>
                <input type="text" id="dni" name="dni">
            </form>
        </section>

        <section class="pagos-payment-method">
            <h2>Método De Pago</h2>
            <br>
            <div class="pagos-payment-logos">
                <img src="visa-logo.png" alt="Visa">
                <img src="amex-logo.png" alt="American Express">
                <img src="mastercard-logo.png" alt="MasterCard">
            </div>
        <br>
            <form>
                <div class="pagos-payment-row">
                    <label for="payment-method">Seleccione Un Método De Pago:</label>
                    <select id="payment-method" name="payment-method">
                        <option value="visa">Visa</option>
                        <option value="mastercard">MasterCard</option>
                    </select>
                </div>
        
                <div class="pagos-payment-row">
                    <label for="card-number">Número De Tarjeta</label>
                    <input type="text" id="card-number" name="card-number" placeholder="---- ---- ---- ----">
                </div>
        
                <div class="pagos-payment-row">
                    <label for="expiry-date">Periodo De Validez</label>
                    <input type="text" id="expiry-date" name="expiry-date" placeholder="ff/MM/ÑÑÑ" pattern="\d{2}/\d{4}" required>
                </div>
        
                <div class="pagos-payment-row">
                    <label for="cvv">Código De Seguridad</label>
                    <input type="text" id="cvv" name="cvv" placeholder="---" pattern="\d{3}" required>
                </div>
            </form>
        
            <div class="pagos-total">
                <h3>Total</h3>
                <br>
                <p style="text-align: center;">$39.000</p>
            </div>
        <br>
            <p class="pagos-disclaimer">Por Favor, Revisa Cuidadosamente Tus Datos Antes De Completar La Compra.</p>
        </section>
        
        <div class="pagos-actions">
            <button type="button" class="pagos-cancel">Cancelar</button>
            <button type="button" class="pagos-buy">Comprar</button>
        </div>
    </div>
</body>