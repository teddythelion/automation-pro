/**
 * Forms JavaScript
 * Handles validation and AJAX form submissions
 */

(function() {
    'use strict';
    
    // Form validation helper
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    function validatePhone(phone) {
        const re = /^[\d\s\-\+\(\)]+$/;
        return re.test(phone) && phone.replace(/\D/g, '').length >= 10;
    }
    
    function showError(input, message) {
        const formGroup = input.closest('.form-group') || input.parentElement;
        
        // Remove existing error
        const existingError = formGroup.querySelector('.form-error');
        if (existingError) {
            existingError.remove();
        }
        
        // Add error class to input
        input.classList.add('border-ai-error');
        
        // Create error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'form-error text-ai-error text-sm mt-1';
        errorDiv.textContent = message;
        
        formGroup.appendChild(errorDiv);
    }
    
    function clearError(input) {
        const formGroup = input.closest('.form-group') || input.parentElement;
        const error = formGroup.querySelector('.form-error');
        
        if (error) {
            error.remove();
        }
        
        input.classList.remove('border-ai-error');
    }
    
    // Real-time validation
    document.querySelectorAll('.form-input[required]').forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            clearError(this);
        });
    });
    
    function validateField(input) {
        const value = input.value.trim();
        const type = input.type;
        const name = input.name;
        
        if (!value && input.required) {
            showError(input, 'This field is required');
            return false;
        }
        
        if (type === 'email' && value && !validateEmail(value)) {
            showError(input, 'Please enter a valid email address');
            return false;
        }
        
        if (type === 'tel' && value && !validatePhone(value)) {
            showError(input, 'Please enter a valid phone number');
            return false;
        }
        
        clearError(input);
        return true;
    }
    
    // Form submission handler
    document.querySelectorAll('.ajax-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate all fields
            let isValid = true;
            const inputs = form.querySelectorAll('.form-input[required]');
            
            inputs.forEach(input => {
                if (!validateField(input)) {
                    isValid = false;
                }
            });
            
            if (!isValid) {
                return;
            }
            
            // Get form data
            const formData = new FormData(form);
            formData.append('action', 'autopro_submit_form');
            formData.append('nonce', autoProData.nonce);
            
            // Submit button
            const submitBtn = form.querySelector('[type="submit"]');
            const originalText = submitBtn.textContent;
            
            // Disable and show loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <svg class="animate-spin h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            `;
            
            // AJAX request
            fetch(autoProData.ajaxUrl, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    showFormMessage(form, 'success', data.data.message || 'Thank you! We\'ll be in touch soon.');
                    
                    // Reset form
                    form.reset();
                } else {
                    // Show error message
                    showFormMessage(form, 'error', data.data.message || 'Something went wrong. Please try again.');
                }
            })
            .catch(error => {
                console.error('Form submission error:', error);
                showFormMessage(form, 'error', 'Network error. Please try again.');
            })
            .finally(() => {
                // Re-enable button
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            });
        });
    });
    
    function showFormMessage(form, type, message) {
        // Remove existing messages
        const existingMessage = form.querySelector('.form-message');
        if (existingMessage) {
            existingMessage.remove();
        }
        
        // Create message
        const messageDiv = document.createElement('div');
        messageDiv.className = `form-message alert alert-${type} mb-4 animate-slide-down`;
        messageDiv.textContent = message;
        
        // Insert at top of form
        form.insertBefore(messageDiv, form.firstChild);
        
        // Auto-remove success messages after 5 seconds
        if (type === 'success') {
            setTimeout(() => {
                messageDiv.remove();
            }, 5000);
        }
    }
    
    // Newsletter form (simple example)
    const newsletterForm = document.getElementById('newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const emailInput = this.querySelector('input[type="email"]');
            const email = emailInput.value.trim();
            
            if (!validateEmail(email)) {
                showError(emailInput, 'Please enter a valid email address');
                return;
            }
            
            // Show success (in real implementation, this would be AJAX)
            showFormMessage(this, 'success', 'Thanks for subscribing!');
            this.reset();
        });
    }
    
})();
