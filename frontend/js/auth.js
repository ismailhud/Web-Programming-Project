/**
 * Authentication Manager for Burch Parking System
 * Handles user authentication, token storage, and API requests
 */
class AuthManager {
    constructor() {
        this.TOKEN_KEY = 'auth_token';
        this.USER_KEY = 'current_user';
        this.API_BASE = 'http://localhost/IsmailHuduti/Recovered-Oct19-Files/WebProgrammingProject/backend/api/v1';;
    }
    
    /**
     * Register new user
     */
    async register(name, email, password, role = 'student') {
        try {
            const response = await fetch(`${this.API_BASE}/auth/register`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ name, email, password, role })
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.setToken(data.data.token);
                this.setUser(data.data);
                return { success: true, user: data.data };
            } else {
                return { success: false, error: data.error || 'Registration failed' };
            }
        } catch (error) {
            console.error('Registration error:', error);
            return { success: false, error: 'Network error' };
        }
    }
    
    /**
     * Login user
     */
    async login(email, password) {
        try {
            const response = await fetch(`${this.API_BASE}/auth/login`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ email, password })
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.setToken(data.data.token);
                this.setUser(data.data);
                return { success: true, user: data.data };
            } else {
                return { success: false, error: data.error || 'Login failed' };
            }
        } catch (error) {
            console.error('Login error:', error);
            return { success: false, error: 'Network error' };
        }
    }
    
    /**
     * Logout user
     */
    async logout() {
        try {
            await fetch(`${this.API_BASE}/auth/logout`, {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${this.getToken()}`
                }
            });
        } catch (error) {
            console.error('Logout error:', error);
        } finally {
            this.clearAuth();
            window.location.href = '/frontend/views/login.html';
        }
    }
    
    /**
     * Get current user from server
     */
    async getCurrentUser() {
        try {
            const response = await fetch(`${this.API_BASE}/auth/me`, {
                headers: {
                    'Authorization': `Bearer ${this.getToken()}`
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.setUser(data.data);
                return data.data;
            } else {
                this.clearAuth();
                return null;
            }
        } catch (error) {
            console.error('Get user error:', error);
            return null;
        }
    }
    
    /**
     * Store token in localStorage
     */
    setToken(token) {
        localStorage.setItem(this.TOKEN_KEY, token);
    }
    
    /**
     * Get token from localStorage
     */
    getToken() {
        return localStorage.getItem(this.TOKEN_KEY);
    }
    
    /**
     * Store user data in localStorage
     */
    setUser(user) {
        localStorage.setItem(this.USER_KEY, JSON.stringify(user));
    }
    
    /**
     * Get user data from localStorage
     */
    getUser() {
        const userJson = localStorage.getItem(this.USER_KEY);
        return userJson ? JSON.parse(userJson) : null;
    }
    
    /**
     * Check if user is authenticated
     */
    isAuthenticated() {
        return !!this.getToken();
    }
    
    /**
     * Check if user is admin
     */
    isAdmin() {
        const user = this.getUser();
        return user && user.role === 'admin';
    }
    
    /**
     * Check if user is staff
     */
    isStaff() {
        const user = this.getUser();
        return user && user.role === 'staff';
    }
    
    /**
     * Check if user has specific role
     */
    hasRole(role) {
        const user = this.getUser();
        return user && user.role === role;
    }
    
    /**
     * Clear authentication data
     */
    clearAuth() {
        localStorage.removeItem(this.TOKEN_KEY);
        localStorage.removeItem(this.USER_KEY);
    }
    
    /**
     * Make authenticated API request
     */
    async apiRequest(endpoint, options = {}) {
        const token = this.getToken();
        
        const headers = {
            'Content-Type': 'application/json',
            ...options.headers
        };
        
        if (token) {
            headers['Authorization'] = `Bearer ${token}`;
        }
        
        try {
            const response = await fetch(`${this.API_BASE}${endpoint}`, {
                ...options,
                headers
            });
            
            // Handle unauthorized
            if (response.status === 401) {
                this.clearAuth();
                window.location.href = '/frontend/views/login.html';
                return null;
            }
            
            return await response.json();
        } catch (error) {
            console.error('API request error:', error);
            throw error;
        }
    }
    
    /**
     * Require authentication (redirect if not authenticated)
     */
    requireAuth() {
        if (!this.isAuthenticated()) {
            window.location.href = '/frontend/views/login.html';
            return false;
        }
        return true;
    }
    
    /**
     * Require admin (redirect if not admin)
     */
    requireAdmin() {
        if (!this.isAuthenticated()) {
            window.location.href = '/frontend/views/login.html';
            return false;
        }
        if (!this.isAdmin()) {
            alert('Access denied. Admin privileges required.');
            window.location.href = '/frontend/views/dashboard.html';
            return false;
        }
        return true;
    }
    
    /**
     * Display user info on page
     */
    displayUserInfo(elementId) {
        const user = this.getUser();
        if (user && document.getElementById(elementId)) {
            document.getElementById(elementId).innerHTML = `
                <strong>${user.name}</strong> (${user.role})
            `;
        }
    }
}

// Create global instance
const auth = new AuthManager();

// Export for modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = AuthManager;
}