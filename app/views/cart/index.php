<div class="container">
    <h1>Shopping Cart</h1>

    <?php if (empty($items)): ?>
        <div class="empty-cart">
            <p>Your cart is empty</p>
            <a href="<?php echo BASE_URL; ?>/product/index" class="btn btn-primary">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div class="cart-container">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="cartItems">
                    <?php foreach ($items as $item): ?>
                        <tr data-product-id="<?php echo $item['product_id']; ?>">
                            <td>
                                <div class="cart-product">
                                    <img src="<?php echo htmlspecialchars($item['image']); ?>"
                                         alt="<?php echo htmlspecialchars($item['name']); ?>">
                                    <span><?php echo htmlspecialchars($item['name']); ?></span>
                                </div>
                            </td>
                            <td class="price">$<?php echo number_format($item['price'], 2); ?></td>
                            <td>
                                <input type="number"
                                       class="quantity-input"
                                       value="<?php echo $item['quantity']; ?>"
                                       min="1"
                                       max="<?php echo $item['stock']; ?>"
                                       onchange="updateCartItem(<?php echo $item['product_id']; ?>, this.value)">
                            </td>
                            <td class="subtotal">$<?php echo number_format($item['subtotal'], 2); ?></td>
                            <td>
                                <button onclick="removeCartItem(<?php echo $item['product_id']; ?>)" class="btn btn-danger">Remove</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="cart-summary">
                <h3>Cart Total: $<span id="cartTotal"><?php echo number_format($total, 2); ?></span></h3>
                <a href="<?php echo BASE_URL; ?>/product/index" class="btn btn-secondary">Continue Shopping</a>
                <button class="btn btn-primary" onclick="checkout()">Proceed to Checkout</button>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function updateCartItem(productId, quantity) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);

    fetch('<?php echo BASE_URL; ?>/cart/update', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const row = document.querySelector(`tr[data-product-id="${productId}"]`);
            row.querySelector('.subtotal').textContent = '$' + data.subtotal;
            document.getElementById('cartTotal').textContent = data.total;
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        alert('An error occurred. Please try again.');
    });
}

function removeCartItem(productId) {
    if (!confirm('Are you sure you want to remove this item?')) {
        return;
    }

    const formData = new FormData();
    formData.append('product_id', productId);

    fetch('<?php echo BASE_URL; ?>/cart/remove', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const row = document.querySelector(`tr[data-product-id="${productId}"]`);
            row.remove();

            document.getElementById('cartTotal').textContent = data.total;
            updateCartCount();

            if (data.cart_count === 0) {
                location.reload();
            }
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        alert('An error occurred. Please try again.');
    });
}

function checkout() {
    alert('Checkout feature coming soon!');
}
</script>

