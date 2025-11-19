<div class="container">
    <h1><?php echo isset($category) ? 'Edit Category' : 'Add New Category'; ?></h1>

    <div id="formMessage"></div>

    <form id="categoryForm" method="POST" class="admin-form">
        <div class="form-group">
            <label for="name">Category Name *</label>
            <input type="text" id="name" name="name" value="<?php echo isset($category) ? htmlspecialchars($category['name']) : ''; ?>" required>
            <span class="error-message" id="nameError"></span>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5"><?php echo isset($category) ? htmlspecialchars($category['description']) : ''; ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?php echo isset($category) ? 'Update' : 'Create'; ?></button>
            <a href="<?php echo BASE_URL; ?>/admin/categories" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
document.getElementById('categoryForm').addEventListener('submit', function(e) {
    e.preventDefault();

    clearErrors();

    const name = document.getElementById('name').value;

    if (!validateRequired(name)) {
        showError('nameError', 'Category name is required');
        return;
    }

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
                window.location.href = '<?php echo BASE_URL; ?>/admin/categories';
            }, 1000);
        } else {
            showFormMessage(data.message, 'error');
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

