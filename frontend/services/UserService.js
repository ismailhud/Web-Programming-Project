/**
 * UserService - Handles all user-related API operations
 */
class UserService extends BaseService {
    constructor() {
        super('/users');
    }
    
    async getAllUsers() {
        return await this.getAll();
    }
    
    async getUserById(id) {
        return await this.get(id);
    }
    
    async createUser(userData) {
        return await this.create(userData);
    }
    
    async updateUser(id, userData) {
        return await this.update(id, userData);
    }
    
    async deleteUser(id) {
        return await this.delete(id);
    }
    
    async getUsersByRole(role) {
        return await this.getAll({ role: role });
    }
    
    async searchUsers(searchTerm) {
        return await this.getAll({ search: searchTerm });
    }
    
    async getMyProfile() {
        return await this.request('GET', '/auth/me');
    }
    
    async updateMyProfile(userData) {
        const currentUser = JSON.parse(localStorage.getItem('auth_user'));
        if (currentUser && currentUser.id) {
            return await this.updateUser(currentUser.id, userData);
        }
        return { success: false, error: 'User not found' };
    }
}

const userService = new UserService();