/**
 * ZoneService - Handles all parking zone-related API operations
 */
class ZoneService extends BaseService {
    constructor() {
        super('/zones');
    }
    
    async getAllZones() {
        return await this.getAll({}, false);
    }
    
    async getZoneById(id) {
        return await this.get(id, false);
    }
    
    async createZone(zoneData) {
        return await this.create(zoneData);
    }
    
    async updateZone(id, zoneData) {
        return await this.update(id, zoneData);
    }
    
    async deleteZone(id) {
        return await this.delete(id);
    }
    
    async getZonesWithAvailability() {
        return await this.request('GET', '/zones/availability', null, false);
    }
    
    async getZoneStats(zoneId) {
        return await this.request('GET', `/zones/${zoneId}/stats`, null, false);
    }
    
    async searchByName(name) {
        return await this.getAll({ name: name }, false);
    }
}

const zoneService = new ZoneService();