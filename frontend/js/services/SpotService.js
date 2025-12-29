/**
 * SpotService - Handles all parking spot-related API operations
 */
class SpotService extends BaseService {
    constructor() {
        super('/spots');
    }
    
    async getAllSpots() {
        return await this.getAll({}, false);
    }
    
    async getSpotById(id) {
        return await this.get(id, false);
    }
    
    async createSpot(spotData) {
        return await this.create(spotData);
    }
    
    async updateSpot(id, spotData) {
        return await this.update(id, spotData);
    }
    
    async deleteSpot(id) {
        return await this.delete(id);
    }
    
    async getSpotsByZone(zoneId) {
        return await this.getAll({ zone_id: zoneId }, false);
    }
    
    async getSpotsByStatus(status) {
        return await this.getAll({ status: status }, false);
    }
    
    async getAvailableSpots() {
        return await this.getSpotsByStatus('available');
    }
    
    async getOccupiedSpots() {
        return await this.getSpotsByStatus('occupied');
    }
    
    async getReservedSpots() {
        return await this.getSpotsByStatus('reserved');
    }
    
    async searchByNumber(spotNumber) {
        return await this.getAll({ spot_number: spotNumber }, false);
    }
    
    async getSpotsCount() {
        return await this.request('GET', '/spots/count', null, false);
    }
}

const spotService = new SpotService();