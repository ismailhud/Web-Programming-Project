// Static Frontend Validation and UI Enhancement
// For Milestone 1 - No backend integration

(function() {
    'use strict';

    // Initialize when page loads
    document.addEventListener('DOMContentLoaded', function() {
        initializeFormValidation();
        initializeUIEnhancements();
        initializeToasts();
    });

    // Form Validation
    function initializeFormValidation() {
        // Get all forms with validation
        const forms = document.querySelectorAll('form[novalidate]');
        
        forms.forEach(function(form) {
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                event.stopPropagation();
                
                if (form.checkValidity()) {
                    handleFormSubmission(form);
                } else {
                    // Custom validation for specific fields
                    validateCustomFields(form);
                }
                
                form.classList.add('was-validated');
            });
        });
    }

    // Custom field validation
    function validateCustomFields(form) {
        // Password confirmation validation
        const password = form.querySelector('#password, #userPassword');
        const confirmPassword = form.querySelector('#confirmPassword');
        
        if (password && confirmPassword) {
            if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('Passwords do not match');
                confirmPassword.classList.add('is-invalid');
            } else {
                confirmPassword.setCustomValidity('');
                confirmPassword.classList.remove('is-invalid');
            }
        }

        // License plate format validation
        const licensePlate = form.querySelector('#licensePlate');
        if (licensePlate) {
            const platePattern = /^[A-Z0-9]{2,3}-[A-Z0-9]{2,4}$/;
            if (!platePattern.test(licensePlate.value.toUpperCase())) {
                licensePlate.setCustomValidity('Please use format: ABC-123 or AB-1234');
                licensePlate.classList.add('is-invalid');
            } else {
                licensePlate.setCustomValidity('');
                licensePlate.classList.remove('is-invalid');
            }
        }

        // Email domain validation (university emails)
        const emailInputs = form.querySelectorAll('input[type="email"]');
        emailInputs.forEach(function(email) {
            if (email.value && !email.value.includes('@university.edu')) {
                email.setCustomValidity('Please use your university email address');
                email.classList.add('is-invalid');
            } else {
                email.setCustomValidity('');
                email.classList.remove('is-invalid');
            }
        });
    }

    // Handle successful form submission (static)
    function handleFormSubmission(form) {
        const formId = form.id;
        const submitButton = form.querySelector('button[type="submit"]');
        
        // Show loading state
        showLoadingState(submitButton);
        
        // Simulate API call delay
        setTimeout(function() {
            hideLoadingState(submitButton);
            
            // Show success message based on form type
            let message = 'Operation completed successfully!';
            
            switch(formId) {
                case 'loginForm':
                    message = 'Login successful! Redirecting to dashboard...';
                    setTimeout(() => window.location.hash = 'dashboard', 1500);
                    break;
                case 'registerForm':
                    message = 'Account created successfully! Please check your email.';
                    setTimeout(() => window.location.hash = 'login', 2000);
                    break;
                case 'userForm':
                    message = 'User has been successfully created!';
                    break;
                case 'vehicleForm':
                    message = 'Vehicle has been successfully registered!';
                    break;
                case 'reservationForm':
                    message = 'Reservation has been successfully created!';
                    break;
                case 'zoneForm':
                    message = 'Zone has been successfully added!';
                    break;
            }
            
            showSuccessToast(message);
            
            // Close modal if form is in a modal
            const modal = form.closest('.modal');
            if (modal) {
                const modalInstance = bootstrap.Modal.getInstance(modal);
                if (modalInstance) {
                    modalInstance.hide();
                }
            }
            
            // Reset form
            form.reset();
            form.classList.remove('was-validated');
            
        }, 2000); // Simulate 2 second processing time
    }

    // Loading states
    function showLoadingState(button) {
        const originalText = button.innerHTML;
        button.dataset.originalText = originalText;
        button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Processing...';
        button.disabled = true;
    }

    function hideLoadingState(button) {
        button.innerHTML = button.dataset.originalText;
        button.disabled = false;
    }

    // Toast notifications
    function initializeToasts() {
        // Initialize Bootstrap toasts
        const toastElements = document.querySelectorAll('.toast');
        toastElements.forEach(function(toastEl) {
            new bootstrap.Toast(toastEl, {
                autohide: true,
                delay: 5000
            });
        });
    }

    function showSuccessToast(message) {
        // Create toast if it doesn't exist
        let toast = document.getElementById('successToast');
        if (!toast) {
            createToastContainer();
            toast = document.getElementById('successToast');
        }
        
        // Update message
        const toastBody = toast.querySelector('.toast-body');
        if (toastBody) {
            toastBody.textContent = message;
        }
        
        // Show toast
        const toastInstance = new bootstrap.Toast(toast);
        toastInstance.show();
    }

    function createToastContainer() {
        const toastHTML = `
            <div class="toast-container position-fixed bottom-0 end-0 p-3">
                <div id="successToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header bg-success text-white">
                        <i class="bi bi-check-circle me-2"></i>
                        <strong class="me-auto">Success</strong>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body">
                        Operation completed successfully!
                    </div>
                </div>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', toastHTML);
    }

    // UI Enhancements
    function initializeUIEnhancements() {
        // Auto-uppercase license plates
        const licensePlateInputs = document.querySelectorAll('#licensePlate');
        licensePlateInputs.forEach(function(input) {
            input.addEventListener('input', function() {
                this.value = this.value.toUpperCase();
            });
        });

        // Phone number formatting
        const phoneInputs = document.querySelectorAll('input[type="tel"]');
        phoneInputs.forEach(function(input) {
            input.addEventListener('input', function() {
                let value = this.value.replace(/\D/g, '');
                if (value.length >= 6) {
                    value = value.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
                } else if (value.length >= 3) {
                    value = value.replace(/(\d{3})(\d{0,3})/, '($1) $2');
                }
                this.value = value;
            });
        });

        // Search/filter functionality (static)
        initializeSearchFilters();
        
        // Real-time validation feedback
        initializeRealTimeValidation();
    }

    // Search and filter functionality
    function initializeSearchFilters() {
        // Users table filter
        const userNameFilter = document.getElementById('filterUserName');
        const userEmailFilter = document.getElementById('filterUserEmail');
        
        if (userNameFilter) {
            userNameFilter.addEventListener('input', function() {
                // In a real app, this would filter the table
                console.log('Filtering users by name:', this.value);
            });
        }

        // Vehicles filter
        const plateFilter = document.getElementById('filterLicensePlate');
        if (plateFilter) {
            plateFilter.addEventListener('input', function() {
                console.log('Filtering vehicles by plate:', this.value);
            });
        }
    }

    // Real-time validation feedback
    function initializeRealTimeValidation() {
        const inputs = document.querySelectorAll('input, select, textarea');
        
        inputs.forEach(function(input) {
            input.addEventListener('blur', function() {
                if (this.checkValidity()) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-valid');
                    this.classList.add('is-invalid');
                }
            });
        });
    }

    // Global functions for onclick handlers
    window.editUser = function(userId) {
        console.log('Edit user:', userId);
        showSuccessToast('Edit user functionality will be implemented in Milestone 2');
    };

    window.viewUser = function(userId) {
        console.log('View user:', userId);
        showSuccessToast('View user details functionality will be implemented in Milestone 2');
    };

    window.suspendUser = function(userId) {
        console.log('Suspend user:', userId);
        showSuccessToast('User suspension functionality will be implemented in Milestone 2');
    };

    window.editVehicle = function(vehicleId) {
        console.log('Edit vehicle:', vehicleId);
        showSuccessToast('Edit vehicle functionality will be implemented in Milestone 2');
    };

    window.viewVehicle = function(vehicleId) {
        console.log('View vehicle:', vehicleId);
        showSuccessToast('View vehicle details functionality will be implemented in Milestone 2');
    };

    window.suspendVehicle = function(vehicleId) {
        console.log('Suspend vehicle:', vehicleId);
        showSuccessToast('Vehicle suspension functionality will be implemented in Milestone 2');
    };

})();