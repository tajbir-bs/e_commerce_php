<div class="container">
    <h1>Admin Dashboard</h1>

    <div class="dashboard-stats">
        <div class="stat-card">
            <h3>Total Products</h3>
            <p class="stat-number"><?php echo $productCount; ?></p>
            <a href="<?php echo BASE_URL; ?>/admin/products" class="btn btn-secondary">Manage Products</a>
        </div>

        <div class="stat-card">
            <h3>Total Categories</h3>
            <p class="stat-number"><?php echo $categoryCount; ?></p>
            <a href="<?php echo BASE_URL; ?>/admin/categories" class="btn btn-secondary">Manage Categories</a>
        </div>

        <div class="stat-card">
            <h3>Total Users</h3>
            <p class="stat-number"><?php echo $userCount; ?></p>
        </div>
    </div>

    <div class="admin-actions">
        <h2>Quick Actions</h2>
        <a href="<?php echo BASE_URL; ?>/admin/createProduct" class="btn btn-primary">Add New Product</a>
        <a href="<?php echo BASE_URL; ?>/admin/createCategory" class="btn btn-primary">Add New Category</a>
    </div>
</div>

