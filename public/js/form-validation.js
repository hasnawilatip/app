/**
 * Form Validation Helper
 * Provides real-time form validation and user-friendly error messages
 */
class FormValidator {
    constructor(formSelector) {
        this.form = document.querySelector(formSelector);
        this.requiredFields = new Map();
        this.init();
    }

    init() {
        if (!this.form) return;

        this.setupRequiredFields();
        this.attachEventListeners();
        this.showRequiredFieldsInfo();
    }

    setupRequiredFields() {
        // Get all required fields
        const requiredInputs = this.form.querySelectorAll('[required], .required');
        
        requiredInputs.forEach(input => {
            const label = this.getFieldLabel(input);
            this.requiredFields.set(input.name, {
                element: input,
                label: label,
                isValid: false
            });
        });
    }

    getFieldLabel(input) {
        const label = this.form.querySelector(`label[for="${input.id}"]`);
        if (label) {
            return label.textContent.replace('*', '').trim();
        }
        
        // Fallback to field name
        return input.name.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
    }

    attachEventListeners() {
        // Real-time validation on input change
        this.requiredFields.forEach((fieldInfo, fieldName) => {
            const element = fieldInfo.element;
            
            element.addEventListener('blur', () => this.validateField(fieldName));
            element.addEventListener('input', () => this.clearFieldError(fieldName));
            element.addEventListener('change', () => this.validateField(fieldName));
        });

        // Form submission validation
        this.form.addEventListener('submit', (e) => this.handleFormSubmission(e));
    }

    validateField(fieldName) {
        const fieldInfo = this.requiredFields.get(fieldName);
        if (!fieldInfo) return true;

        const element = fieldInfo.element;
        const value = element.value.trim();
        let isValid = true;
        let errorMessage = '';

        // Check if required field is empty
        if (element.required && !value) {
            isValid = false;
            errorMessage = `${fieldInfo.label} harus diisi.`;
        }
        // Check specific field validations
        else if (value) {
            const validationResult = this.validateSpecificField(element, value);
            isValid = validationResult.isValid;
            errorMessage = validationResult.message;
        }

        fieldInfo.isValid = isValid;
        this.showFieldError(element, isValid ? '' : errorMessage);
        
        return isValid;
    }

    validateSpecificField(element, value) {
        const fieldType = element.type;
        const fieldName = element.name;

        // Email validation
        if (fieldType === 'email' && value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                return { isValid: false, message: 'Format email tidak valid.' };
            }
        }

        // Phone number validation
        if (fieldName.includes('telp') || fieldName.includes('phone')) {
            const phoneRegex = /^[\d\-\+\(\)\s]{10,15}$/;
            if (!phoneRegex.test(value)) {
                return { isValid: false, message: 'Format nomor telepon tidak valid.' };
            }
        }

        // Date validation
        if (fieldType === 'date' && value) {
            const inputDate = new Date(value);
            const today = new Date();
            
            if (fieldName.includes('lahir') && inputDate >= today) {
                return { isValid: false, message: 'Tanggal lahir harus sebelum hari ini.' };
            }
            
            if (fieldName.includes('masuk') && inputDate > today) {
                return { isValid: false, message: 'Tanggal masuk tidak boleh lebih dari hari ini.' };
            }
        }

        // Alamat validation (minimum length)
        if (fieldName === 'alamat' && value.length < 10) {
            return { isValid: false, message: 'Alamat minimal 10 karakter.' };
        }

        // NISN validation (if exists)
        if (fieldName === 'nisn' && value) {
            if (!/^\d{10}$/.test(value)) {
                return { isValid: false, message: 'NISN harus 10 digit angka.' };
            }
        }

        return { isValid: true, message: '' };
    }

    showFieldError(element, message) {
        // Remove existing error
        this.clearFieldError(element.name);

        if (message) {
            // Add error class
            element.classList.add('is-invalid');
            
            // Create or update error message
            let errorDiv = element.parentNode.querySelector('.invalid-feedback');
            if (!errorDiv) {
                errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback';
                element.parentNode.appendChild(errorDiv);
            }
            errorDiv.textContent = message;
        }
    }

    clearFieldError(fieldName) {
        const fieldInfo = this.requiredFields.get(fieldName);
        if (!fieldInfo) return;

        const element = fieldInfo.element;
        element.classList.remove('is-invalid');
        
        const errorDiv = element.parentNode.querySelector('.invalid-feedback');
        if (errorDiv) {
            errorDiv.textContent = '';
        }
    }

    handleFormSubmission(event) {
        let isFormValid = true;
        const emptyRequiredFields = [];

        // Validate all required fields
        this.requiredFields.forEach((fieldInfo, fieldName) => {
            const isValid = this.validateField(fieldName);
            if (!isValid) {
                isFormValid = false;
                if (!fieldInfo.element.value.trim()) {
                    emptyRequiredFields.push(fieldInfo.label);
                }
            }
        });

        if (!isFormValid) {
            event.preventDefault();
            
            // Show comprehensive error message
            this.showFormError(emptyRequiredFields);
            
            // Focus on first invalid field
            const firstInvalidField = this.form.querySelector('.is-invalid');
            if (firstInvalidField) {
                firstInvalidField.focus();
                firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    }

    showFormError(emptyFields) {
        // Remove existing alerts
        const existingAlert = this.form.querySelector('.validation-alert');
        if (existingAlert) {
            existingAlert.remove();
        }

        if (emptyFields.length === 0) return;

        // Create error alert
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-danger alert-dismissible validation-alert';
        alertDiv.innerHTML = `
            <h6><i class="bx bx-error-circle me-2"></i>Form Belum Lengkap</h6>
            <p class="mb-2">Field berikut ini wajib diisi:</p>
            <ul class="mb-2">
                ${emptyFields.map(field => `<li>${field}</li>`).join('')}
            </ul>
            <small class="text-muted">Silakan lengkapi semua field yang bertanda (*) wajib diisi.</small>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        // Insert at the beginning of form
        this.form.insertBefore(alertDiv, this.form.firstChild);

        // Auto-hide after 10 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 10000);
    }

    showRequiredFieldsInfo() {
        const requiredCount = this.requiredFields.size;
        if (requiredCount === 0) return;

        // Create info badge
        const infoBadge = document.createElement('div');
        infoBadge.className = 'alert alert-info mb-3';
        infoBadge.innerHTML = `
            <i class="bx bx-info-circle me-2"></i>
            Form ini memiliki <strong>${requiredCount} field wajib</strong> yang harus diisi. 
            Field yang bertanda <span class="text-danger">*</span> wajib diisi.
        `;

        // Insert after form header
        const cardBody = this.form.closest('.card-body');
        if (cardBody) {
            const existingInfo = cardBody.querySelector('.alert-info');
            if (!existingInfo) {
                cardBody.insertBefore(infoBadge, this.form);
            }
        }
    }

    // Public method to validate form programmatically
    validateForm() {
        let isValid = true;
        this.requiredFields.forEach((fieldInfo, fieldName) => {
            if (!this.validateField(fieldName)) {
                isValid = false;
            }
        });
        return isValid;
    }
}

// Auto-initialize for forms with validation
document.addEventListener('DOMContentLoaded', function() {
    // Initialize form validation for common forms
    const forms = document.querySelectorAll('form[data-validate="true"], .needs-validation');
    
    forms.forEach(form => {
        new FormValidator(`#${form.id}` || 'form');
    });

    // Initialize for forms without specific selectors but have required fields
    if (forms.length === 0) {
        const formsWithRequired = document.querySelectorAll('form:has([required])');
        formsWithRequired.forEach(form => {
            if (!form.id) {
                form.id = 'form-' + Math.random().toString(36).substr(2, 9);
            }
            new FormValidator(`#${form.id}`);
        });
    }
});

// Export for use in other scripts
window.FormValidator = FormValidator;
