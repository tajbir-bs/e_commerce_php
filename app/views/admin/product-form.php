<div class="container">
    <h1><?php echo isset($product) ? 'Edit Product' : 'Add New Product'; ?></h1>

    <div id="formMessage"></div>

    <form id="productForm" method="POST" class="admin-form">
        <div class="form-group">
            <label for="name">Product Name *</label>
            <input type="text" id="name" name="name" value="<?php echo isset($product) ? htmlspecialchars($product['name']) : ''; ?>" required>
            <span class="error-message" id="nameError"></span>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5"><?php echo isset($product) ? htmlspecialchars($product['description']) : ''; ?></textarea>
        </div>

        <div class="form-group">
            <label for="price">Price *</label>
            <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo isset($product) ? $product['price'] : ''; ?>" required>
            <span class="error-message" id="priceError"></span>
        </div>

        <div class="form-group">
            <label for="stock">Stock *</label>
            <input type="number" id="stock" name="stock" min="0" value="<?php echo isset($product) ? $product['stock'] : ''; ?>" required>
            <span class="error-message" id="stockError"></span>
        </div>

        <div class="form-group">
            <label for="category_id">Category *</label>
            <select id="category_id" name="category_id" required>
                <option value="">Select a category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['id']; ?>"
                            <?php echo (isset($product) && $product['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?php echo isset($product) ? 'Update' : 'Create'; ?></button>
            <a href="<?php echo BASE_URL; ?>/admin/products" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
document.getElementById('productForm').addEventListener('submit', function(e) {
    e.preventDefault();

    clearErrors();

    const name = document.getElementById('name').value;
    const price = document.getElementById('price').value;
    const stock = document.getElementById('stock').value;

    let isValid = true;

    if (!validateRequired(name)) {
        showError('nameError', 'Product name is required');
        isValid = false;
    }

    if (!validateRequired(price) || parseFloat(price) <= 0) {
        showError('priceError', 'Price must be greater than 0');
        isValid = false;
    }

    if (!validateRequired(stock) || parseInt(stock) < 0) {
        showError('stockError', 'Stock cannot be negative');
        isValid = false;
    }

    if (!isValid) return;

    const formData = new FormData(this);
    formData.append('ajax', '1');

    fetch(this.action || window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showFormMessage(data.message, 'success');
            setTimeout(() => {
                window.location.href = '<?php echo BASE_URL; ?>/admin/products';
            }, 1000);
        } else {
            if (data.errors) {
                showFormMessage(data.errors.join('<br>'), 'error');
            } else {
                showFormMessage(data.message, 'error');
            }
        }
    })
    .catch(error => {
        showFormMessage('An error occurred. Please try again.', 'error');
    });
});

function showFormMessage(message, type) {
    const messageDiv = document.getElementById('formMessage');
    messageDiv.className = 'alert alert-' + type;
    messageDiv.innerHTML = message;
}
</script>

