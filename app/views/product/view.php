<div class="container">
    <div class="product-detail">
        <div class="product-detail-image">
            <img src="<?php echo BASE_URL; ?>/public/images/<?php echo htmlspecialchars($product['image']); ?>"
                 alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>

        <div class="product-detail-info">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <p class="product-category">Category: <?php echo htmlspecialchars($product['category_name']); ?></p>
            <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
            <p class="product-stock">Available Stock: <span id="stockDisplay"><?php echo $product['stock']; ?></span></p>

            <div class="product-description">
                <h3>Description</h3>
                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>

            <?php if (isset($_SESSION['user_id']) && $product['stock'] > 0): ?>
                <div class="quantity-selector">
                    <label for="quantity">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                </div>
                <button onclick="addToCartWithQuantity(<?php echo $product['id']; ?>)" class="btn btn-primary">Add to Cart</button>
            <?php elseif (!isset($_SESSION['user_id'])): ?>
                <p class="login-message">Please <a href="<?php echo BASE_URL; ?>/auth/login">login</a> to purchase</p>
            <?php else: ?>
                <p class="out-of-stock">Out of Stock</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function addToCartWithQuantity(productId) {
    const quantity = document.getElementById('quantity').value;

    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);

    fetch('<?php echo BASE_URL; ?>/cart/add', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            updateCartCount();
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        alert('An error occurred. Please try again.');
    });
}
</script>

