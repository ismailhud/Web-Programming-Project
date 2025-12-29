/**
 * VehicleService - Handles all vehicle-related API operations
 */
class VehicleService extends BaseService {
    constructor() {
        super('/vehicles');
    }
    
    async getAllVehicles() {
        return await this.getAll();
    }
    
    async getVehicleById(id) {
        return await this.get(id);
    }
    
    async getMyVehicles() {
        return await this.request('GET', '/vehicles/my');
    }
    
    async createVehicle(vehicleData) {
        return await this.create(vehicleData);
    }
    
    async updateVehicle(id, vehicleData) {
        return await this.update(id, vehicleData);
    }
    
    async deleteVehicle(id) {
        return await this.delete(id);
    }
    
    async getVehiclesByUser(userId) {
        return await this.getAll({ user_id: userId });
    }
    
    async getVehiclesByType(type) {
        return await this.getAll({ type: type });
    }
    
    async searchByPlate(plateNumber) {
        return await this.getAll({ plate_number: plateNumber });
    }
    
    validatePlateNumber(plateNumber) {
        const regex = /^[A-Z]{2,3}-[A-Z]-[0-9]{3,4}$/;
        return regex.test(plateNumber);
    }
}

const vehicleService = new VehicleService();