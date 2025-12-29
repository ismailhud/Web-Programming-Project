/**
 * Validator - Client-side form validation utility
 */
class Validator {
    
    static isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    static isValidBurchEmail(email) {
        const burchRegex = /^[^\s@]+@burch\.edu\.ba$/;
        return burchRegex.test(email);
    }
    
    static isValidPassword(password) {
        if (password.length < 6) return { valid: false, message: 'Password must be at least 6 characters' };
        if (!/[A-Z]/.test(password)) return { valid: false, message: 'Password must contain at least one uppercase letter' };
        if (!/[a-z]/.test(password)) return { valid: false, message: 'Password must contain at least one lowercase letter' };
        if (!/[0-9]/.test(password)) return { valid: false, message: 'Password must contain at least one number' };
        return { valid: true, message: 'Password is strong' };
    }
    
    static isValidName(name) {
        const nameRegex = /^[a-zA-Z\s]{2,100}$/;
        return nameRegex.test(name);
    }
    
    static isRequired(value) {
        return value !== null && value !== undefined && value.trim() !== '';
    }
    
    static minLength(value, min) {
        return value.length >= min;
    }
    
    static maxLength(value, max) {
        return value.length <= max;
    }
    
    static isValidPlateNumber(plate) {
        const plateRegex = /^[A-Z]{2,3}-[A-Z]-[0-9]{3,4}$/;
        return plateRegex.test(plate);
    }
    
    static isFutureDate(dateString) {
        const inputDate = new Date(dateString);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        return inputDate >= today;
    }
    
    static isValidTime(time) {
        const timeRegex = /^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/;
        return timeRegex.test(time);
    }
    
    static isEndTimeAfterStart(startTime, endTime) {
        return endTime > startTime;
    }
    
    static showError(inputElement, message) {
        this.clearError(inputElement);
        inputElement.classList.add('is-invalid');
        const errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback';
        errorDiv.textContent = message;
        inputElement.parentNode.appendChild(errorDiv);
    }
    
    static clearError(inputElement) {
        inputElement.classList.remove('is-invalid');
        const errorDiv = inputElement.parentNode.querySelector('.invalid-feedback');
        if (errorDiv) {
            errorDiv.remove();
        }
    }
    
    static showSuccess(inputElement) {
        this.clearError(inputElement);
        inputElement.classList.add('is-valid');
    }
    
    static clearValidation(inputElement) {
        inputElement.classList.remove('is-invalid', 'is-valid');
        const errorDiv = inputElement.parentNode.querySelector('.invalid-feedback');
        if (errorDiv) {
            errorDiv.remove();
        }
    }
    
    static sanitizeInput(input) {
        const temp = document.createElement('div');
        temp.textContent = input;
        return temp.innerHTML;
    }
}