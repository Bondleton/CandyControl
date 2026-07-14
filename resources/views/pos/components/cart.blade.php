<div class="cart-container">

    <!-- Header del Carrito -->
    <div class="cart-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="font-sweet h5 mb-0 text-candy-primary">
                <i class="fas fa-shopping-cart me-2"></i>
                Carrito
            </h5>
            <button class="btn btn-sm text-danger fw-bold" onclick="clearCart()" title="Vaciar carrito">
                <i class="fas fa-trash-alt me-1"></i> Vaciar
            </button>
        </div>
    </div>

    <!-- Items del Carrito -->
    <div class="cart-items">
        <div class="cart-empty">
            <i class="fas fa-shopping-cart"></i>
            <p class="fw-bold mb-1">Carrito Vacío</p>
            <small>Agrega productos para comenzar</small>
        </div>
    </div>

    <!-- Footer con Totales -->
    <div class="cart-footer">
        <!-- Totales -->
        <div class="cart-total-row">
            <span>Subtotal</span>
            <span id="subtotalAmount">$0.00</span>
        </div>
        <div class="cart-total-row">
            <span>IVA (16%)</span>
            <span id="taxAmount">$0.00</span>
        </div>

        <div class="cart-total-final">
            <span class="fw-bold">Total</span>
            <span class="cart-total-amount" id="totalAmount">$0.00</span>
        </div>

        <!-- Métodos de Pago -->
        <div class="d-flex gap-2 my-3">
            <button class="btn-payment-method active" onclick="selectPayment('efectivo', this)">
                <i class="fas fa-money-bill-wave me-1"></i> Efectivo
            </button>
            <button class="btn-payment-method" onclick="selectPayment('tarjeta', this)">
                <i class="fas fa-credit-card me-1"></i> Tarjeta
            </button>
        </div>

        <!-- Botón de Cobro -->
        <button class="btn-checkout" id="btnCheckout" onclick="openCheckoutModal()" disabled>
            <i class="fas fa-check-circle me-2"></i>
            Procesar Pago
        </button>
    </div>

</div>
