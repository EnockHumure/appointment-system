document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registerForm');
    const registerBtn = document.getElementById('registerBtn');
    const modal = document.getElementById('messageModal');
    const modalMessage = document.getElementById('modalMessage');
    const closeModal = document.querySelector('.close');

    // Form fields
    const fullName = document.getElementById('fullName');
    const username = document.getElementById('username');
    const email = document.getElementById('email');
    const phone = document.getElementById('phone');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirmPassword');
    const terms = document.getElementById('terms');

    // Error elements
    const fullNameError = document.getElementById('fullNameError');
    const usernameError = document.getElementById('usernameError');
    const emailError = document.getElementById('emailError');
    const phoneError = document.getElementById('phoneError');
    const passwordError = document.getElementById('passwordError');
    const confirmPasswordError = document.getElementById('confirmPasswordError');
    const termsError = document.getElementById('termsError');

    // Validation functions
    function validateFullName() {
        const value = fullName.value.trim();
        if (value.length < 2) {
            showError(fullName, fullNameError, 'Full name must be at least 2 characters');
            return false;
        }
        if (value.length > 100) {
            showError(fullName, fullNameError, 'Full name must be less than 100 characters');
            return false;
        }
        if (!/^[a-zA-Z\s]+$/.test(value)) {
            showError(fullName, fullNameError, 'Full name can only contain letters and spaces');
            return false;
        }
        showSuccess(fullName, fullNameError);
        return true;
    }

    function validateUsername() {
        const value = username.value.trim();
        if (value.length < 3) {
            showError(username, usernameError, 'Username must be at least 3 characters');
            return false;
        }
        if (value.length > 50) {
            showError(username, usernameError, 'Username must be less than 50 characters');
            return false;
        }
        if (!/^[a-zA-Z0-9_]+$/.test(value)) {
            showError(username, usernameError, 'Username can only contain letters, numbers, and underscores');
            return false;
        }
        showSuccess(username, usernameError);
        return true;
    }

    function validateEmail() {
        const value = email.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            showError(email, emailError, 'Please enter a valid email address');
            return false;
        }
        showSuccess(email, emailError);
        return true;
    }

    function validatePhone() {
        const value = phone.value.trim();
        if (value && !/^[0-9+\-\s()]+$/.test(value)) {
            showError(phone, phoneError, 'Please enter a valid phone number');
            return false;
        }
        showSuccess(phone, phoneError);
        return true;
    }

    function validatePassword() {
        const value = password.value;
        if (value.length < 8) {
            showError(password, passwordError, 'Password must be at least 8 characters');
            return false;
        }
        showSuccess(password, passwordError);
        return true;
    }

    function validateConfirmPassword() {
        const value = confirmPassword.value;
        const passwordValue = password.value;
        if (value !== passwordValue) {
            showError(confirmPassword, confirmPasswordError, 'Passwords do not match');
            return false;
        }
        if (value.length < 8) {
            showError(confirmPassword, confirmPasswordError, 'Password must be at least 8 characters');
            return false;
        }
        showSuccess(confirmPassword, confirmPasswordError);
        return true;
    }

    function validateTerms() {
        if (!terms.checked) {
            showError(terms, termsError, 'You must agree to the terms and conditions');
            return false;
        }
        showSuccess(terms, termsError);
        return true;
    }

    function showError(input, errorElement, message) {
        input.classList.add('error');
        input.classList.remove('success');
        errorElement.textContent = message;
    }

    function showSuccess(input, errorElement) {
        input.classList.remove('error');
        input.classList.add('success');
        errorElement.textContent = '';
    }

    function showModal(message, isSuccess = false) {
        modalMessage.innerHTML = message;
        modalMessage.className = isSuccess ? 'success-message' : 'error-message';
        modal.style.display = 'block';
    }

    function hideModal() {
        modal.style.display = 'none';
    }

    // Event listeners for real-time validation
    fullName.addEventListener('blur', validateFullName);
    username.addEventListener('blur', validateUsername);
    email.addEventListener('blur', validateEmail);
    phone.addEventListener('blur', validatePhone);
    password.addEventListener('blur', validatePassword);
    confirmPassword.addEventListener('blur', validateConfirmPassword);
    terms.addEventListener('change', validateTerms);

    // Password confirmation validation on input
    confirmPassword.addEventListener('input', function() {
        if (confirmPassword.value.length > 0) {
            validateConfirmPassword();
        }
    });

    // Modal close events
    closeModal.addEventListener('click', hideModal);
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            hideModal();
        }
    });

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Validate all fields
        const isFullNameValid = validateFullName();
        const isUsernameValid = validateUsername();
        const isEmailValid = validateEmail();
        const isPhoneValid = validatePhone();
        const isPasswordValid = validatePassword();
        const isConfirmPasswordValid = validateConfirmPassword();
        const isTermsValid = validateTerms();

        const isFormValid = isFullNameValid && isUsernameValid && isEmailValid && 
                        isPhoneValid && isPasswordValid && isConfirmPasswordValid && isTermsValid;

        if (!isFormValid) {
            showModal('Please fix the errors in the form before submitting.');
            return;
        }

        // Disable button and show loading
        registerBtn.textContent = 'Creating Account...';
        registerBtn.disabled = true;
        registerBtn.classList.add('loading');

        // Prepare form data
        const formData = new FormData();
        formData.append('full_name', fullName.value.trim());
        formData.append('username', username.value.trim());
        formData.append('email', email.value.trim());
        formData.append('phone', phone.value.trim());
        formData.append('password', password.value);

        // Send registration request
        fetch('register_process.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showModal(`
                    <h3>Registration Successful!</h3>
                    <p>Your account has been created successfully.</p>
                    <p>You can now <a href="login.html">login here</a>.</p>
                `, true);
                form.reset();
                // Remove success classes
                document.querySelectorAll('.success').forEach(el => {
                    el.classList.remove('success');
                });
            } else {
                showModal(`<h3>Registration Failed</h3><p>${data.message}</p>`);
            }
        })
        .catch(error => {
            console.error('Registration error:', error);
            showModal('<h3>Registration Failed</h3><p>An error occurred. Please try again later.</p>');
        })
        .finally(() => {
            registerBtn.textContent = 'Create Account';
            registerBtn.disabled = false;
            registerBtn.classList.remove('loading');
        });
    });
});
