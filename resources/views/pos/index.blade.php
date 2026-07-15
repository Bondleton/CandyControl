@extends('layouts.dashboard')
@section('title', 'Punto de Venta')
@section('page-title', 'Punto de Venta')
{{-- 
@push('styles')
    <style>
        /* ============================================
           POS LAYOUT
           ============================================ */
        .pos-container {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 1.5rem;
            height: calc(100vh - 180px);
        }

        .pos-products-section {
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .pos-cart-section {
            display: flex;
            flex-direction: column;
        }

        /* ============================================
           BARRA DE BÚSQUEDA Y FILTROS
           ============================================ */
        .search-bar {
            background: white;
            border-radius: 1rem;
            border: 2px solid rgba(251, 182, 206, 0.2);
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .search-input {
            border: 2px solid #FCE7F3 !important;
            border-radius: 0.75rem !important;
            padding: 0.75rem 1rem 0.75rem 2.5rem !important;
            font-weight: 500 !important;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            border-color: var(--candy-pink) !important;
            box-shadow: 0 0 0 0.25rem rgba(244, 63, 94, 0.1) !important;
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-tertiary);
            z-index: 10;
        }

        .btn-filter {
            padding: 0.5rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.75rem;
            font-weight: 700;
            border: 2px solid #FCE7F3;
            background: white;
            color: var(--text-tertiary);
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .btn-filter:hover {
            border-color: var(--candy-pink);
            color: var(--candy-pink);
            background: var(--bg-pink-light);
        }

        .btn-filter.active {
            background: var(--candy-pink);
            color: white;
            border-color: var(--candy-pink);
        }

        /* ============================================
           CUADRÍCULA DE PRODUCTOS
           ============================================ */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 1rem;
            overflow-y: auto;
            padding-right: 0.5rem;
        }

        .products-grid::-webkit-scrollbar {
            width: 6px;
        }

        .products-grid::-webkit-scrollbar-track {
            background: transparent;
        }

        .products-grid::-webkit-scrollbar-thumb {
            background: #FCE7F3;
            border-radius: 3px;
        }

        .product-card {
            background: white;
            border-radius: 1rem;
            border: 2px solid rgba(251, 182, 206, 0.2);
            padding: 1rem;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -10px rgba(244, 63, 94, 0.2);
            border-color: var(--candy-pink);
        }

        .product-card:active {
            transform: scale(0.98);
        }

        .product-code {
            font-size: 0.65rem;
            color: var(--text-light);
            font-weight: 600;
            letter-spacing: 0.05em;
        }

        .product-name {
            font-weight: 700;
            color: var(--text-primary);
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
            line-height: 1.3;
        }

        .product-price {
            font-family: 'Lilita One', cursive;
            color: var(--candy-pink);
            font-size: 1.3rem;
        }

        .product-stock {
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.2em 0.5em;
            border-radius: 0.5rem;
        }

        .stock-ok {
            background: #D1FAE5;
            color: #059669;
        }

        .stock-low {
            background: #FEE2E2;
            color: #DC2626;
            animation: pulse 2s infinite;
        }

        .product-category-badge {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 0.2em 0.5em;
            border-radius: 0.5rem;
        }

        /* ============================================
           CARRITO DE COMPRAS
           ============================================ */
        .cart-container {
            background: white;
            border-radius: 1.5rem;
            border: 2px solid rgba(251, 182, 206, 0.2);
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .cart-header {
            padding: 1.25rem;
            border-bottom: 2px solid #FCE7F3;
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
        }

        .cart-items::-webkit-scrollbar {
            width: 4px;
        }

        .cart-items::-webkit-scrollbar-track {
            background: transparent;
        }

        .cart-items::-webkit-scrollbar-thumb {
            background: #FCE7F3;
            border-radius: 2px;
        }

        .cart-item {
            background: #F8FAFC;
            border-radius: 0.75rem;
            padding: 0.75rem;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        .cart-item:hover {
            background: #F1F5F9;
        }

        .cart-item-name {
            font-weight: 700;
            color: var(--text-primary);
            font-size: 0.8rem;
            margin-bottom: 0.25rem;
        }

        .cart-item-price {
            font-weight: 700;
            color: var(--candy-pink);
            font-size: 0.85rem;
        }

        .btn-qty {
            width: 28px;
            height: 28px;
            border-radius: 0.5rem;
            border: 1px solid #E2E8F0;
            background: white;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.8rem;
            padding: 0;
        }

        .btn-qty:hover {
            background: var(--bg-pink-light);
            border-color: var(--candy-pink);
            color: var(--candy-pink);
        }

        .btn-qty:active {
            transform: scale(0.95);
        }

        .cart-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: var(--text-light);
        }

        .cart-empty i {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        /* ============================================
           RESUMEN Y PAGO
           ============================================ */
        .cart-footer {
            border-top: 2px solid #FCE7F3;
            padding: 1.25rem;
        }

        .cart-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .cart-total-final {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 0.75rem;
            border-top: 2px dashed #FCE7F3;
            margin-top: 0.5rem;
        }

        .cart-total-amount {
            font-family: 'Lilita One', cursive;
            color: var(--candy-pink);
            font-size: 1.5rem;
        }

        .btn-payment-method {
            flex: 1;
            padding: 0.75rem;
            border-radius: 0.75rem;
            font-size: 0.75rem;
            font-weight: 700;
            border: 2px solid #FCE7F3;
            background: white;
            color: var(--text-tertiary);
            transition: all 0.3s ease;
            cursor: pointer;
            text-align: center;
        }

        .btn-payment-method:hover {
            border-color: var(--candy-pink);
            color: var(--candy-pink);
        }

        .btn-payment-method.active {
            background: var(--candy-pink);
            color: white;
            border-color: var(--candy-pink);
        }

        .btn-checkout {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(45deg, var(--candy-pink), var(--candy-amber));
            color: white;
            border: none;
            border-radius: 1rem;
            font-family: 'Lilita One', cursive;
            font-size: 1.1rem;
            letter-spacing: 0.05em;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(244, 63, 94, 0.4);
        }

        .btn-checkout:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        /* ============================================
           MODAL DE COBRO
           ============================================ */
        .modal-content {
            border-radius: 1.5rem !important;
            border: 2px solid rgba(251, 182, 206, 0.3) !important;
        }

        .ticket-print {
            background: #F8FAFC;
            border-radius: 1rem;
            padding: 1.5rem;
            font-family: 'Courier New', monospace;
            font-size: 0.8rem;
            border: 1px dashed #E2E8F0;
        }

        .ticket-print hr {
            border-style: dashed;
            border-color: #E2E8F0;
        }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 992px) {
            .pos-container {
                grid-template-columns: 1fr;
                height: auto;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
        }
    </style>
@endpush --}}

@section('content')

    <div class="pos-container">

        <!-- SECCIÓN IZQUIERDA: Productos -->
        <div class="pos-products-section">

            <!-- Barra de Búsqueda y Filtros -->
            <div class="search-bar">
                <div class="row g-2 align-items-center">
                    <!-- Buscador -->
                    <div class="col-md-6">
                        <div class="position-relative">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" id="searchProduct" class="form-control search-input"
                                placeholder="Buscar por nombre o código de barras..." onkeyup="filterProducts()">
                        </div>
                    </div>

                    <!-- Filtros de Categoría -->
                    <div class="col-md-6">
                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn-filter active" onclick="filterByCategory('all', this)">
                                <i class="fas fa-border-all me-1"></i> Todos
                            </button>
                            <button class="btn-filter" onclick="filterByCategory('gomitas', this)">
                                🍬 Gomitas
                            </button>
                            <button class="btn-filter" onclick="filterByCategory('chocolates', this)">
                                🍫 Chocolates
                            </button>
                            <button class="btn-filter" onclick="filterByCategory('paletas', this)">
                                🍭 Paletas
                            </button>
                            <button class="btn-filter" onclick="filterByCategory('granel', this)">
                                🎒 Granel
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cuadrícula de Productos -->
            <div class="products-grid" id="productsGrid">
                @include('pos.components.product-grid')
            </div>

        </div>

        <!-- SECCIÓN DERECHA: Carrito -->
        <div class="pos-cart-section">
            @include('pos.components.cart')
        </div>

    </div>

    <!-- Modal de Cobro -->
    @include('pos.components.checkout-modal')

@endsection

@push('scripts')
    <script>
        // ============================================
        // DATOS DE PRODUCTOS (Simulación)
        // ============================================
        let products = [{
                id: 1,
                code: '7501002',
                name: 'Panditas Ricolino (Bolsa)',
                category: 'gomitas',
                price: 15.00,
                stock: 120,
                minStock: 20
            },
            {
                id: 2,
                code: '7501015',
                name: 'Chocolates Kisses Avellana',
                category: 'chocolates',
                price: 4.50,
                stock: 8,
                minStock: 15
            },
            {
                id: 3,
                code: '7501022',
                name: 'Paletas de Cajeta Coronado',
                category: 'paletas',
                price: 8.00,
                stock: 95,
                minStock: 10
            },
            {
                id: 4,
                code: '7501036',
                name: 'Malvavisco Gigante De la Rosa',
                category: 'granel',
                price: 3.50,
                stock: 150,
                minStock: 25
            },
            {
                id: 5,
                code: '7501048',
                name: 'Pulparindo de Tamarindo',
                category: 'granel',
                price: 4.00,
                stock: 3,
                minStock: 30
            },
            {
                id: 6,
                code: '7501051',
                name: 'Huevitos de Chocolate Surtido',
                category: 'chocolates',
                price: 12.00,
                stock: 65,
                minStock: 10
            },
            {
                id: 7,
                code: '7501066',
                name: 'Gomitas Aciditas de Gusano',
                category: 'gomitas',
                price: 2.50,
                stock: 200,
                minStock: 20
            },
            {
                id: 8,
                code: '7501078',
                name: 'Bubulubu Clásico',
                category: 'chocolates',
                price: 10.00,
                stock: 45,
                minStock: 15
            },
            {
                id: 9,
                code: '7501089',
                name: 'Paleta Payaso Ricolino',
                category: 'paletas',
                price: 6.00,
                stock: 80,
                minStock: 10
            },
            {
                id: 10,
                code: '7501090',
                name: 'Mazapán De la Rosa',
                category: 'granel',
                price: 5.00,
                stock: 200,
                minStock: 30
            },
        ];

        // ============================================
        // ESTADO DEL CARRITO
        // ============================================
        let cart = [];
        let selectedPayment = 'efectivo';
        let currentCategory = 'all';

        // ============================================
        // FUNCIONES DE PRODUCTOS
        // ============================================
        function filterProducts() {
            const searchTerm = document.getElementById('searchProduct').value.toLowerCase();
            let filtered = products;

            // Filtrar por categoría
            if (currentCategory !== 'all') {
                filtered = filtered.filter(p => p.category === currentCategory);
            }

            // Filtrar por búsqueda
            if (searchTerm) {
                filtered = filtered.filter(p =>
                    p.name.toLowerCase().includes(searchTerm) ||
                    p.code.includes(searchTerm)
                );
            }

            renderProducts(filtered);
        }

        function filterByCategory(category, button) {
            currentCategory = category;

            // Actualizar botones activos
            document.querySelectorAll('.btn-filter').forEach(btn => {
                btn.classList.remove('active');
            });
            button.classList.add('active');

            filterProducts();
        }

        function renderProducts(productsToShow) {
            const grid = document.getElementById('productsGrid');

            if (productsToShow.length === 0) {
                grid.innerHTML = `
                <div class="text-center py-5" style="grid-column: 1 / -1;">
                    <i class="fas fa-search fa-3x mb-3" style="color: var(--text-light);"></i>
                    <p class="text-candy-tertiary fw-bold">No se encontraron productos</p>
                </div>
            `;
                return;
            }

            grid.innerHTML = productsToShow.map(product => `
            <div class="product-card" onclick="addToCart(${product.id})">
                <span class="product-category-badge bg-${getCategoryColor(product.category)}-light text-${getCategoryColor(product.category)}">
                    ${getCategoryIcon(product.category)}
                </span>

                <div class="product-code mb-1">${product.code}</div>
                <div class="product-name">${product.name}</div>

                <div class="d-flex justify-content-between align-items-end">
                    <div class="product-price">$${product.price.toFixed(2)}</div>
                    <span class="product-stock ${product.stock <= product.minStock ? 'stock-low' : 'stock-ok'}">
                        ${product.stock} pzs
                    </span>
                </div>
            </div>
        `).join('');
        }

        function getCategoryColor(category) {
            const colors = {
                'gomitas': 'pink',
                'chocolates': 'amber',
                'paletas': 'purple',
                'granel': 'mint'
            };
            return colors[category] || 'secondary';
        }

        function getCategoryIcon(category) {
            const icons = {
                'gomitas': '🍬',
                'chocolates': '🍫',
                'paletas': '🍭',
                'granel': '🎒'
            };
            return icons[category] || '📦';
        }

        // ============================================
        // FUNCIONES DEL CARRITO
        // ============================================
        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            if (!product) return;

            if (product.stock <= 0) {
                showToast('Producto agotado', 'error');
                return;
            }

            const existingItem = cart.find(item => item.id === productId);

            if (existingItem) {
                if (existingItem.quantity >= product.stock) {
                    showToast('Stock insuficiente', 'warning');
                    return;
                }
                existingItem.quantity++;
            } else {
                cart.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    quantity: 1,
                    maxStock: product.stock
                });
            }

            updateCart();
            showToast(`${product.name} agregado`, 'success');
        }

        function updateQuantity(productId, change) {
            const item = cart.find(item => item.id === productId);
            if (!item) return;

            item.quantity += change;

            if (item.quantity <= 0) {
                cart = cart.filter(item => item.id !== productId);
            }

            if (item.quantity > item.maxStock) {
                item.quantity = item.maxStock;
                showToast('Stock máximo alcanzado', 'warning');
            }

            updateCart();
        }

        function removeFromCart(productId) {
            cart = cart.filter(item => item.id !== productId);
            updateCart();
        }

        function clearCart() {
            if (cart.length === 0) return;

            if (confirm('¿Estás seguro de vaciar el carrito?')) {
                cart = [];
                updateCart();
                showToast('Carrito vaciado', 'info');
            }
        }

        function updateCart() {
            const cartContainer = document.querySelector('.cart-items');
            const cartFooter = document.querySelector('.cart-footer');

            if (cart.length === 0) {
                cartContainer.innerHTML = `
                <div class="cart-empty">
                    <i class="fas fa-shopping-cart"></i>
                    <p class="fw-bold mb-1">Carrito Vacío</p>
                    <small>Agrega productos para comenzar</small>
                </div>
            `;
                document.getElementById('subtotalAmount').textContent = '$0.00';
                document.getElementById('taxAmount').textContent = '$0.00';
                document.getElementById('totalAmount').textContent = '$0.00';
                document.getElementById('btnCheckout').disabled = true;
                return;
            }

            cartContainer.innerHTML = cart.map(item => `
            <div class="cart-item">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="flex-grow-1">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-price">$${(item.price * item.quantity).toFixed(2)}</div>
                    </div>
                    <button class="btn btn-sm text-danger" onclick="removeFromCart(${item.id})" title="Eliminar">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn-qty" onclick="updateQuantity(${item.id}, -1)">-</button>
                        <span class="fw-bold text-candy-primary">${item.quantity}</span>
                        <button class="btn-qty" onclick="updateQuantity(${item.id}, 1)">+</button>
                    </div>
                    <small class="text-candy-tertiary">
                        Stock: ${item.maxStock}
                    </small>
                </div>
            </div>
        `).join('');

            // Calcular totales
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const tax = subtotal * 0.16;
            const total = subtotal + tax;

            document.getElementById('subtotalAmount').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('taxAmount').textContent = `$${tax.toFixed(2)}`;
            document.getElementById('totalAmount').textContent = `$${total.toFixed(2)}`;
            document.getElementById('btnCheckout').disabled = false;
        }

        function selectPayment(method, button) {
            selectedPayment = method;

            document.querySelectorAll('.btn-payment-method').forEach(btn => {
                btn.classList.remove('active');
            });
            button.classList.add('active');
        }

        // ============================================
        // CHECKOUT
        // ============================================
        function openCheckoutModal() {
            if (cart.length === 0) {
                showToast('El carrito está vacío', 'warning');
                return;
            }

            // Llenar datos del ticket
            const ticketProducts = document.getElementById('ticketProducts');
            ticketProducts.innerHTML = cart.map(item => `
            <div class="d-flex justify-content-between mb-1">
                <span>${item.name} x${item.quantity}</span>
                <span>$${(item.price * item.quantity).toFixed(2)}</span>
            </div>
        `).join('');

            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0) * 1.16;
            document.getElementById('ticketTotal').textContent = `$${total.toFixed(2)}`;
            document.getElementById('ticketPayment').textContent = selectedPayment === 'efectivo' ? 'Efectivo' : 'Tarjeta';
            document.getElementById('ticketDate').textContent = new Date().toLocaleString('es-MX');
            document.getElementById('ticketNumber').textContent = 'T-' + Math.floor(1000 + Math.random() * 9000);

            // Mostrar modal
            const modal = new bootstrap.Modal(document.getElementById('checkoutModal'));
            modal.show();
        }

        function completeSale() {
            // Descontar stock
            cart.forEach(item => {
                const product = products.find(p => p.id === item.id);
                if (product) {
                    product.stock -= item.quantity;
                }
            });

            // Limpiar carrito
            cart = [];
            updateCart();
            filterProducts();

            // Cerrar modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('checkoutModal'));
            modal.hide();

            showToast('¡Venta completada! 🎉', 'success');
        }

        // ============================================
        // TOAST NOTIFICATIONS
        // ============================================
        function showToast(message, type = 'info') {
            // Crear contenedor de toasts si no existe
            let toastContainer = document.getElementById('toastContainer');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.id = 'toastContainer';
                toastContainer.style.cssText = 'position: fixed; top: 1rem; right: 1rem; z-index: 9999;';
                document.body.appendChild(toastContainer);
            }

            const colors = {
                success: 'linear-gradient(45deg, #059669, #10B981)',
                error: 'linear-gradient(45deg, #DC2626, #EF4444)',
                warning: 'linear-gradient(45deg, #D97706, #F59E0B)',
                info: 'linear-gradient(45deg, #2563EB, #3B82F6)'
            };

            const icons = {
                success: 'fa-check-circle',
                error: 'fa-times-circle',
                warning: 'fa-exclamation-triangle',
                info: 'fa-info-circle'
            };

            const toast = document.createElement('div');
            toast.style.cssText = `
            background: ${colors[type]};
            color: white;
            padding: 0.75rem 1.25rem;
            border-radius: 0.75rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
            font-size: 0.85rem;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2);
            animation: slideIn 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        `;
            toast.innerHTML = `<i class="fas ${icons[type]}"></i> ${message}`;

            toastContainer.appendChild(toast);

            setTimeout(() => {
                toast.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // Inicializar
        document.addEventListener('DOMContentLoaded', function() {
            updateCart();
        });
    </script>

    <style>
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }

            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    </style>
@endpush
