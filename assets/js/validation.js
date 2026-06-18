/**
 * EventEase - Registration form validation and AJAX submission
 */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('registrationForm');
    if (!form) return;

    const submitBtn = document.getElementById('submitBtn');
    const formAlert = document.getElementById('formAlert');

    const validators = {
        full_name: (value) => {
            if (value.trim().length < 2) return 'Full name must be at least 2 characters.';
            if (value.trim().length > 100) return 'Full name must be 100 characters or fewer.';
            if (!/^[a-zA-Z\s'.-]+$/.test(value.trim())) return 'Name contains invalid characters.';
            return '';
        },
        email: (value) => {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(value.trim())) return 'Please enter a valid email address.';
            return '';
        },
        student_id: (value) => {
            if (!/^[A-Za-z0-9]{5,20}$/.test(value.trim())) {
                return 'Student ID must be 5–20 alphanumeric characters.';
            }
            return '';
        },
        phone: (value) => {
            const cleaned = value.replace(/[\s\-()]/g, '');
            if (!/^\+?[0-9]{10,15}$/.test(cleaned)) {
                return 'Please enter a valid phone number (10–15 digits).';
            }
            return '';
        },
        dietary_notes: (value) => {
            if (value.trim().length > 255) return 'Dietary notes must be 255 characters or fewer.';
            return '';
        },
    };

    function showFieldError(fieldName, message) {
        const input = form.elements[fieldName];
        const errorEl = document.getElementById(`${fieldName}_error`);
        if (input) {
            input.classList.toggle('invalid', Boolean(message));
            input.classList.toggle('valid', !message && input.value.trim() !== '');
        }
        if (errorEl) {
            errorEl.textContent = message;
        }
    }

    function validateField(fieldName) {
        const input = form.elements[fieldName];
        if (!input || !validators[fieldName]) return true;
        const message = validators[fieldName](input.value);
        showFieldError(fieldName, message);
        return message === '';
    }

    function validateForm() {
        let isValid = true;
        Object.keys(validators).forEach((fieldName) => {
            if (!validateField(fieldName)) {
                isValid = false;
            }
        });
        return isValid;
    }

    function showAlert(message, type) {
        if (!formAlert) return;
        formAlert.textContent = message;
        formAlert.className = `alert alert-${type}`;
        formAlert.classList.remove('hidden');
        formAlert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    Object.keys(validators).forEach((fieldName) => {
        const input = form.elements[fieldName];
        if (!input) return;

        input.addEventListener('blur', () => validateField(fieldName));
        input.addEventListener('input', () => {
            if (input.classList.contains('invalid')) {
                validateField(fieldName);
            }
        });
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (!validateForm()) {
            showAlert('Please fix the errors below before submitting.', 'error');
            return;
        }

        const formData = new FormData(form);
        const payload = Object.fromEntries(formData.entries());

        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting...';

        try {
            const response = await fetch('api/register.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            });

            const result = await response.json();

            if (result.success) {
                showAlert(result.message, 'success');
                form.reset();
                Object.keys(validators).forEach((fieldName) => showFieldError(fieldName, ''));
            } else {
                if (result.errors) {
                    Object.entries(result.errors).forEach(([field, message]) => {
                        showFieldError(field, message);
                    });
                }
                showAlert(result.message || 'Registration failed.', 'error');
            }
        } catch (error) {
            showAlert('Network error. Please check your connection and try again.', 'error');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Submit Registration';
        }
    });
});
