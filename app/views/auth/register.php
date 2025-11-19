<div class="container">
    <div class="auth-form-container">
        <h2>Register</h2>

        <?php if (isset($errors) && !empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div id="registerMessage"></div>

        <form id="registerForm" method="POST" action="<?php echo BASE_URL; ?>/auth/register">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
                <span class="error-message" id="usernameError"></span>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
                <span class="error-message" id="emailError"></span>
            </div>

            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" required>
                <span class="error-message" id="fullNameError"></span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <span class="error-message" id="passwordError"></span>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
                <span class="error-message" id="confirmPasswordError"></span>
            </div>

            <button type="submit" class="btn btn-primary">Register</button>
        </form>

        <p class="auth-link">Already have an account? <a href="<?php echo BASE_URL; ?>/auth/login">Login here</a></p>
    </div>
</div>

<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {
    e.preventDefault();

    // Clear previous errors
    clearErrors();

    const username = document.getElementById('username').value;
    const email = document.getElementById('email').value;
    const fullName = document.getElementById('full_name').value;
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;

    // Client-side validation
    let isValid = true;

    if (!validateRequired(username)) {
        showError('usernameError', 'Username is required');
        isValid = false;
    }

    if (!validateEmail(email)) {
        showError('emailError', 'Please enter a valid email');
        isValid = false;
    }

    if (!validateRequired(fullName)) {
        showError('fullNameError', 'Full name is required');
        isValid = false;
    }

    if (!validateMinLength(password, 6)) {
        showError('passwordError', 'Password must be at least 6 characters');
        isValid = false;
    }

    if (password !== confirmPassword) {
        showError('confirmPasswordError', 'Passwords do not match');
        isValid = false;
    }

    if (!isValid) return;

    // Submit via AJAX
    const formData = new FormData(this);
    formData.append('ajax', '1');

    fetch('<?php echo BASE_URL; ?>/auth/register', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('Registration successful! Redirecting to login...', 'success');
            setTimeout(() => {
                window.location.href = '<?php echo BASE_URL; ?>/auth/login';
            }, 1500);
        } else {
            if (data.errors) {
                showMessage(data.errors.join('<br>'), 'error');
            } else {
                showMessage('Registration failed. Please try again.', 'error');
            }
        }
    })
    .catch(error => {
        showMessage('An error occurred. Please try again.', 'error');
    });
});

function showMessage(message, type) {
    const messageDiv = document.getElementById('registerMessage');
    messageDiv.className = 'alert alert-' + type;
    messageDiv.innerHTML = message;
}
</script>

