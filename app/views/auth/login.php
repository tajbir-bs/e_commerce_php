<div class="container">
    <div class="auth-form-container">
        <h2>Login</h2>

        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div id="loginMessage"></div>

        <form id="loginForm" method="POST" action="<?php echo BASE_URL; ?>/auth/login">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
                <span class="error-message" id="usernameError"></span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <span class="error-message" id="passwordError"></span>
            </div>

            <button type="submit" class="btn btn-primary">Login</button>
        </form>

        <p class="auth-link">Don't have an account? <a href="<?php echo BASE_URL; ?>/auth/register">Register here</a></p>
    </div>
</div>

<script>
$('#loginForm').on('submit', function(e) {
    e.preventDefault();

    clearErrors();

    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;

    let isValid = true;

    if (!validateRequired(username)) {
        showError('usernameError', 'Username is required');
        isValid = false;
    }

    if (!validateRequired(password)) {
        showError('passwordError', 'Password is required');
        isValid = false;
    }

    if (!isValid) return;

    $.post('<?php echo BASE_URL; ?>/auth/login', $(this).serialize())
        .done(function(data) {
            if (data.success) {
                showMessage('Login successful! Redirecting...', 'success');
                setTimeout(function() {
                    window.location.href = '<?php echo BASE_URL; ?>/home/index';
                }, 1000);
            } else {
                showMessage(data.message, 'error');
            }
        })
        .fail(function() {
            showMessage('An error occurred. Please try again.', 'error');
        });
    });

function showMessage(message, type) {
    const messageDiv = document.getElementById('loginMessage');
    messageDiv.className = 'alert alert-' + type;
    messageDiv.textContent = message;
}
</script>

