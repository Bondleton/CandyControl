<div class="modal fade" id="checkoutModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header border-0 pb-0">
                <h5 class="font-sweet h5 text-candy-primary">
                    <i class="fas fa-check-circle me-2" style="color: #059669;"></i>
                    ¡Venta Completada!
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body - Ticket -->
            <div class="modal-body">
                <div class="ticket-print">
                    <!-- Encabezado del Ticket -->
                    <div class="text-center mb-3">
                        <h6 class="font-sweet mb-1" style="color: var(--candy-pink);">CANDYCONTROL POS</h6>
                        <small>Sucursal Central</small><br>
                        <small id="ticketDate"></small>
                    </div>

                    <hr>

                    <!-- Productos -->
                    <div id="ticketProducts"></div>

                    <hr>

                    <!-- Total -->
                    <div class="d-flex justify-content-between fw-bold">
                        <span>TOTAL:</span>
                        <span id="ticketTotal" style="color: var(--candy-pink);"></span>
                    </div>

                    <div class="d-flex justify-content-between mt-1">
                        <small>Método de pago:</small>
                        <small id="ticketPayment"></small>
                    </div>

                    <hr>

                    <!-- Footer Ticket -->
                    <div class="text-center">
                        <small>Ticket: <strong id="ticketNumber"></strong></small><br>
                        <small>¡Gracias por tu compra!</small><br>
                        <small style="color: var(--candy-pink);">🍬 Vuelve pronto 🍬</small>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-candy-primary w-100" onclick="completeSale()">
                    <i class="fas fa-check me-2"></i>
                    Nueva Venta
                </button>
            </div>

        </div>
    </div>
</div>
