@foreach ($products ?? [] as $product)
    <div class="product-card" onclick="addToCart({{ $product['id'] }})">
        <span class="product-category-badge" style="background: #FCE7F3; color: #F43F5E;">
            🍬
        </span>
        <div class="product-code mb-1">{{ $product['code'] }}</div>
        <div class="product-name">{{ $product['name'] }}</div>
        <div class="d-flex justify-content-between align-items-end">
            <div class="product-price">${{ number_format($product['price'], 2) }}</div>
            <span class="product-stock stock-ok">{{ $product['stock'] }} pzs</span>
        </div>
    </div>
@endforeach
