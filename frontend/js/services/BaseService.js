/**
 * BaseService - Base class for all API services
 */
class BaseService {
    constructor(baseEndpoint) {
        this.API_BASE = 'https://burchparking.infinityfreeapp.com/backend/api/v1';
        this.endpoint = baseEndpoint;
    }
    
    getToken() {
        return localStorage.getItem('auth_token');
    }
    
    getHeaders(includeAuth = true) {
        const headers = {
            'Content-Type': 'application/json'
        };
        
        if (includeAuth) {
            const token = this.getToken();
            if (token) {
                headers['Authorization'] = `Bearer ${token}`;
            }
        }
        
        return headers;
    }
    
    async request(method, url, data = null, includeAuth = true) {
        try {
            const options = {
                method: method,
                headers: this.getHeaders(includeAuth)
            };
            
            if (data && (method === 'POST' || method === 'PUT')) {
                options.body = JSON.stringify(data);
            }
            
            const response = await fetch(`${this.API_BASE}${url}`, options);
            
            if (response.status === 401) {
                localStorage.removeItem('auth_token');
                localStorage.removeItem('auth_user');
                window.location.href = '/frontend/views/login.html';
                return null;
            }
            
            const result = await response.json();
            return result;
            
        } catch (error) {
            console.error('API Request Error:', error);
            return {
                success: false,
                error: error.message || 'Network error'
            };
        }
    }
    
    async get(id = null, includeAuth = true) {
        const url = id ? `${this.endpoint}/${id}` : this.endpoint;
        return await this.request('GET', url, null, includeAuth);
    }
    
    async create(data, includeAuth = true) {
        return await this.request('POST', this.endpoint, data, includeAuth);
    }
    
    async update(id, data, includeAuth = true) {
        return await this.request('PUT', `${this.endpoint}/${id}`, data, includeAuth);
    }
    
    async delete(id, includeAuth = true) {
        return await this.request('DELETE', `${this.endpoint}/${id}`, null, includeAuth);
    }
    
    async getAll(filters = {}, includeAuth = true) {
        const queryString = new URLSearchParams(filters).toString();
        const url = queryString ? `${this.endpoint}?${queryString}` : this.endpoint;
        return await this.request('GET', url, null, includeAuth);
    }
}