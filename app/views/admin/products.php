<div class="container">
    <h1>Manage Products</h1>

    <a href="<?php echo BASE_URL; ?>/admin/createProduct" class="btn btn-primary">Add New Product</a>

    <div id="message"></div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="productsTable">
            <?php foreach ($products as $product): ?>
                <tr data-id="<?php echo $product['id']; ?>">
                    <td><?php echo $product['id']; ?></td>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                    <td>$<?php echo number_format($product['price'], 2); ?></td>
                    <td><?php echo $product['stock']; ?></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>/admin/editProduct/<?php echo $product['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                        <button onclick="deleteProduct(<?php echo $product['id']; ?>)" class="btn btn-sm btn-danger">Delete</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
function deleteProduct(id) {
    if (!confirm('Are you sure you want to delete this product?')) {
        return;
    }

    const formData = new FormData();
    formData.append('id', id);

    fetch('<?php echo BASE_URL; ?>/admin/deleteProduct', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove row from table
            document.querySelector(`tr[data-id="${id}"]`).remove();
            showMessage(data.message, 'success');
        } else {
            showMessage(data.message, 'error');
        }
    })
    .catch(error => {
        showMessage('An error occurred. Please try again.', 'error');
    });
}

function showMessage(message, type) {
    const messageDiv = document.getElementById('message');
    messageDiv.className = 'alert alert-' + type;
    messageDiv.textContent = message;

    setTimeout(() => {
        messageDiv.className = '';
        messageDiv.textContent = '';
    }, 3000);
}
</script>

