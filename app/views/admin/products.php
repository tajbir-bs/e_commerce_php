<div class="container">
    <h1>Manage Products</h1>

    <div style="margin-bottom: 20px;">
        <a href="<?php echo BASE_URL; ?>/admin/createProduct" class="btn btn-primary">Add New Product</a>
        <a href="<?php echo BASE_URL; ?>/admin/downloadProductsCsv" class="btn btn-success">Download CSV</a>
        <button onclick="document.getElementById('csvUploadInput').click()" class="btn btn-info">Upload CSV</button>
        <input type="file" id="csvUploadInput" accept=".csv" style="display: none;" onchange="uploadCsv(this)">
    </div>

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

function uploadCsv(input) {
    const file = input.files[0];

    if (!file) {
        return;
    }

    if (!file.name.endsWith('.csv')) {
        showMessage('Please select a CSV file', 'error');
        input.value = '';
        return;
    }

    showMessage('Uploading CSV file...', 'info');

    const formData = new FormData();
    formData.append('csv_file', file);

    fetch('<?php echo BASE_URL; ?>/admin/uploadProductsCsv', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showMessage(data.message, 'success');
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                let errorMessage = data.message;
                if (data.errors && data.errors.length > 0) {
                    errorMessage += '\n' + data.errors.slice(0, 5).join('\n');
                    if (data.errors.length > 5) {
                        errorMessage += '\n... and ' + (data.errors.length - 5) + ' more error(s)';
                    }
                }
                showMessage(errorMessage, 'error');
            }
        })
        .catch(error => {
            showMessage('An error occurred while uploading. Please try again.', 'error');
        })
        .finally(() => {
            input.value = '';
        });
}


function showMessage(message, type) {
    const messageDiv = document.getElementById('message');
    messageDiv.className = 'alert alert-' + type;
    messageDiv.textContent = message;
    messageDiv.style.whiteSpace = 'pre-line'; // Allow line breaks

    setTimeout(() => {
        messageDiv.className = '';
        messageDiv.textContent = '';
        messageDiv.style.whiteSpace = 'normal';
    }, 5000);
}
</script>

