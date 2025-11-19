
function validateRequired(value) {
    return value !== null && value !== undefined && value.trim() !== '';
}

function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function validateMinLength(value, minLength) {
    return value.length >= minLength;
}

function validateMaxLength(value, maxLength) {
    return value.length <= maxLength;
}

function validateRange(value, min, max) {
    const num = parseFloat(value);
    return !isNaN(num) && num >= min && num <= max;
}

function validatePositive(value) {
    const num = parseFloat(value);
    return !isNaN(num) && num > 0;
}

function validatePasswordStrength(password) {
    // At least 6 characters, contains letter and number
    const hasLength = password.length >= 6;
    const hasLetter = /[a-zA-Z]/.test(password);
    const hasNumber = /[0-9]/.test(password);

    return {
        isValid: hasLength && hasLetter && hasNumber,
        hasLength,
        hasLetter,
        hasNumber
    };
}

function showError(elementId, message) {
    const errorElement = document.getElementById(elementId);
    if (errorElement) {
        errorElement.textContent = message;
        errorElement.style.display = 'block';

        // Add error class to input
        const inputElement = errorElement.previousElementSibling;
        if (inputElement && inputElement.tagName === 'INPUT') {
            inputElement.style.borderColor = '#e74c3c';
        }
    }
}

function clearErrors() {
    const errorElements = document.querySelectorAll('.error-message');
    errorElements.forEach(element => {
        element.textContent = '';
        element.style.display = 'none';
    });

    // Remove error styling from inputs
    const inputs = document.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.style.borderColor = '#ddd';
    });
}

function setupRealTimeValidation() {
    // Email validation
    const emailInputs = document.querySelectorAll('input[type="email"]');
    emailInputs.forEach(input => {
        input.addEventListener('blur', function() {
            const errorId = this.id + 'Error';
            if (this.value && !validateEmail(this.value)) {
                showError(errorId, 'Please enter a valid email address');
            } else {
                const errorElement = document.getElementById(errorId);
                if (errorElement) {
                    errorElement.textContent = '';
                    this.style.borderColor = '#ddd';
                }
            }
        });
    });

    const confirmPasswordInput = document.getElementById('confirm_password');
    const passwordInput = document.getElementById('password');

    if (confirmPasswordInput && passwordInput) {
        confirmPasswordInput.addEventListener('input', function() {
            if (this.value && this.value !== passwordInput.value) {
                showError('confirmPasswordError', 'Passwords do not match');
            } else {
                const errorElement = document.getElementById('confirmPasswordError');
                if (errorElement) {
                    errorElement.textContent = '';
                    this.style.borderColor = '#ddd';
                }
            }
        });
    }

    const numberInputs = document.querySelectorAll('input[type="number"]');
    numberInputs.forEach(input => {
        input.addEventListener('blur', function() {
            const min = parseFloat(this.getAttribute('min'));
            const max = parseFloat(this.getAttribute('max'));
            const value = parseFloat(this.value);
            const errorId = this.id + 'Error';

            if (this.value && isNaN(value)) {
                showError(errorId, 'Please enter a valid number');
            } else if (!isNaN(min) && value < min) {
                showError(errorId, `Value must be at least ${min}`);
            } else if (!isNaN(max) && value > max) {
                showError(errorId, `Value must not exceed ${max}`);
            } else {
                const errorElement = document.getElementById(errorId);
                if (errorElement) {
                    errorElement.textContent = '';
                    this.style.borderColor = '#ddd';
                }
            }
        });
    });

    const requiredInputs = document.querySelectorAll('input[required], select[required], textarea[required]');
    requiredInputs.forEach(input => {
        input.addEventListener('blur', function() {
            const errorId = this.id + 'Error';
            if (!this.value.trim()) {
                showError(errorId, 'This field is required');
            } else {
                const errorElement = document.getElementById(errorId);
                if (errorElement) {
                    errorElement.textContent = '';
                    this.style.borderColor = '#ddd';
                }
            }
        });
    });
}


document.addEventListener('DOMContentLoaded', function() {
    setupRealTimeValidation();
});


function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;

    let isValid = true;
    clearErrors();

    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        if (!validateRequired(field.value)) {
            showError(field.id + 'Error', 'This field is required');
            isValid = false;
        }
    });

    const emailFields = form.querySelectorAll('input[type="email"]');
    emailFields.forEach(field => {
        if (field.value && !validateEmail(field.value)) {
            showError(field.id + 'Error', 'Please enter a valid email');
            isValid = false;
        }
    });

    const numberFields = form.querySelectorAll('input[type="number"]');
    numberFields.forEach(field => {
        const min = parseFloat(field.getAttribute('min'));
        const max = parseFloat(field.getAttribute('max'));
        const value = parseFloat(field.value);

        if (field.value && !isNaN(min) && value < min) {
            showError(field.id + 'Error', `Value must be at least ${min}`);
            isValid = false;
        }

        if (field.value && !isNaN(max) && value > max) {
            showError(field.id + 'Error', `Value must not exceed ${max}`);
            isValid = false;
        }
    });

    return isValid;
}

function sanitizeInput(input) {
    const temp = document.createElement('div');
    temp.textContent = input;
    return temp.innerHTML;
}

function formatCurrency(amount) {
    return '$' + parseFloat(amount).toFixed(2);
}

window.validateRequired = validateRequired;
window.validateEmail = validateEmail;
window.validateMinLength = validateMinLength;
window.validateMaxLength = validateMaxLength;
window.validateRange = validateRange;
window.validatePositive = validatePositive;
window.validatePasswordStrength = validatePasswordStrength;
window.showError = showError;
window.clearErrors = clearErrors;
window.validateForm = validateForm;
window.sanitizeInput = sanitizeInput;
window.formatCurrency = formatCurrency;

