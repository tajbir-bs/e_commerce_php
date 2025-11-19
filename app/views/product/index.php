<div class="container">
    <h1>All Products</h1>

    <div class="products-grid">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>"
                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                <div class="product-info">
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></p>
                    <p class="product-price">
                        $<?php echo number_format($product['price'], 2); ?>
                        <span class="discount-result" id="discount-<?php echo $product['id']; ?>"></span>
                    </p>
                    <p class="product-stock">Stock: <?php echo $product['stock']; ?></p>
                    <div class="product-actions">
                        <a href="<?php echo BASE_URL; ?>/product/view/<?php echo $product['id']; ?>" class="btn btn-secondary">View Details</a>
                        <?php if (isset($_SESSION['user_id']) && $product['stock'] > 0): ?>
                            <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn btn-primary">Add to Cart</button>
                        <?php endif; ?>
                        <button onclick="checkDiscount(<?php echo $product['id']; ?>, <?php echo $product['price']; ?>)" class="btn btn-discount" id="discount-btn-<?php echo $product['id']; ?>">
                            🎁 Check Discount
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
    function checkDiscount(productId, originalPrice) {
        const discountResult = document.getElementById('discount-' + productId);
        const discountBtn = document.getElementById('discount-btn-' + productId);

        discountBtn.disabled = true;
        discountResult.innerHTML = '<span class="spinner">🎰</span>';

        fetch('<?php echo BASE_URL; ?>/product/checkDiscount', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ product_id: productId })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const discount = data.discount;
                    const newPrice = originalPrice * (1 - discount / 100);
                    const emoji = discount >= 50 ? '🎉' : discount >= 25 ? '🎁' : discount >= 10 ? '✨' : '💫';

                    discountResult.innerHTML = `<span class="discount-badge ${discount >= 50 ? 'mega' : discount >= 25 ? 'great' : 'good'}">
                ${emoji} ${discount}% OFF! <br>
                <span class="new-price">$${newPrice.toFixed(2)}</span>
            </span>`;

                    discountBtn.textContent = '🎊 Lucky!';
                } else {
                    discountResult.innerHTML = '<span class="no-discount">😊 No discount today</span>';
                    discountBtn.textContent = '❌ Try Again';
                }

                setTimeout(() => {
                    discountBtn.disabled = false;
                }, 3000);
            })
            .catch(error => {
                console.error('Error:', error);
                discountResult.innerHTML = '<span class="error">❌ Error</span>';
                discountBtn.disabled = false;
            });
    }
</script>