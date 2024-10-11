<body id="payments">
    <div class="pagos-container">
        <header class="pagos-header">
            <h1>Comprando</h1>
            <p>Registra tu cuenta de EventoXpress y disfruta de tus eventos favoritos.</p>
        </header>

        <main>
            <section class="pagos-event-info">
                <div class="pagos-event-image">
                    <img src="event-image.png" alt="Imagen del Evento">
                </div>
                <table class="pagos-event-details">
                    <thead>
                        <tr>
                            <th>Evento</th>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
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
                <h2>Datos del Comprador</h2>
                <form method="POST" action="tu-action-url-aqui">
                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre" required>
                    </div>
                    <div class="form-group">
                        <label for="apellido">Apellido</label>
                        <input type="text" id="apellido" name="apellido" required>
                    </div>
                    <div class="form-group">
                        <label for="email">E-Mail</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="re-email">Repetir E-Mail</label>
                        <input type="email" id="re-email" name="re-email" required>
                    </div>
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" required>
                    </div>
                    <div class="form-group">
                        <label for="dni">DNI</label>
                        <input type="text" id="dni" name="dni" required>
                    </div>
                </form>
            </section>

            <section class="pagos-payment-method">
                <h2>Método de Pago</h2>
                <div class="pagos-payment-logos">
                    <img src="visa-logo.png" alt="Visa">
                    <img src="amex-logo.png" alt="American Express">
                    <img src="mastercard-logo.png" alt="MasterCard">
                </div>
                <form method="POST" action="tu-action-url-aqui">
                    <div class="pagos-payment-row">
                        <label for="payment-method">Seleccione un Método de Pago:</label>
                        <select id="payment-method" name="payment-method" required>
                            <option value="visa">Visa</option>
                            <option value="mastercard">MasterCard</option>
                        </select>
                    </div>
                    <div class="pagos-payment-row">
                        <label for="card-number">Número de Tarjeta</label>
                        <input type="text" id="card-number" name="card-number" placeholder="---- ---- ---- ----" required>
                    </div>
                    <div class="pagos-payment-row">
                        <label for="expiry-date">Periodo de Validez</label>
                        <input type="text" id="expiry-date" name="expiry-date" placeholder="MM/YYYY" pattern="\d{2}/\d{4}" required>
                    </div>
                    <div class="pagos-payment-row">
                        <label for="cvv">Código de Seguridad</label>
                        <input type="text" id="cvv" name="cvv" placeholder="---" pattern="\d{3}" required>
                    </div>
                </form>

                <div class="pagos-total">
                    <h3>Total</h3>
                    <p style="text-align: center;">$39.000</p>
                </div>
                <p class="pagos-disclaimer">Por favor, revisa cuidadosamente tus datos antes de completar la compra.</p>
            </section>

            <div class="pagos-actions">
                <button type="button" class="pagos-cancel">Cancelar</button>
                <button type="submit" class="pagos-buy">Comprar</button>
            </div>
        </main>
    </div>
</body>