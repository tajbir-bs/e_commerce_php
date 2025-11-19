<div class="container">
    <h1>Manage Categories</h1>

    <a href="<?php echo BASE_URL; ?>/admin/createCategory" class="btn btn-primary">Add New Category</a>

    <div id="message"></div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Product Count</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="categoriesTable">
            <?php foreach ($categories as $category): ?>
                <tr data-id="<?php echo $category['id']; ?>">
                    <td><?php echo $category['id']; ?></td>
                    <td><?php echo htmlspecialchars($category['name']); ?></td>
                    <td><?php echo htmlspecialchars($category['description']); ?></td>
                    <td><?php echo $category['product_count']; ?></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>/admin/editCategory/<?php echo $category['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                        <button onclick="deleteCategory(<?php echo $category['id']; ?>)" class="btn btn-sm btn-danger">Delete</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
function deleteCategory(id) {
    if (!confirm('Are you sure you want to delete this category?')) {
        return;
    }

    const formData = new FormData();
    formData.append('id', id);

    fetch('<?php echo BASE_URL; ?>/admin/deleteCategory', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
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

