<div class="container">
    <h1>Welcome to <?php echo Config::SITE_NAME; ?></h1>


    <section class="categories-section">
        <h2>Shop by Category</h2>
        <div class="categories-grid">
            <?php foreach ($categories as $category): ?>
                <a href="<?php echo BASE_URL; ?>/product/category/<?php echo $category['id']; ?>" class="category-card">
                    <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                    <p><?php echo htmlspecialchars($category['description']); ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section">
        <h2>Featured Products</h2>
        <div id="productsGrid" class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>"
                             alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></p>
                        <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                        <p class="product-stock">Stock: <?php echo $product['stock']; ?></p>
                        <div class="product-actions">
                            <a href="<?php echo BASE_URL; ?>/product/view/<?php echo $product['id']; ?>" class="btn btn-secondary">View Details</a>
                            <?php if (isset($_SESSION['user_id']) && $product['stock'] > 0): ?>
                                <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn btn-primary">Add to Cart</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

