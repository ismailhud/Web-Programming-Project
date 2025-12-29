/**
 * ReservationService - Handles all reservation-related API operations
 */
class ReservationService extends BaseService {
    constructor() {
        super('/reservations');
    }
    
    async getAllReservations() {
        return await this.getAll();
    }
    
    async getReservationById(id) {
        return await this.get(id);
    }
    
    async getMyReservations() {
        return await this.request('GET', '/reservations/my');
    }
    
    async createReservation(reservationData) {
        return await this.create(reservationData);
    }
    
    async updateReservation(id, reservationData) {
        return await this.update(id, reservationData);
    }
    
    async deleteReservation(id) {
        return await this.delete(id);
    }
    
    async cancelReservation(id) {
        return await this.updateReservation(id, { status: 'cancelled' });
    }
    
    async confirmReservation(id) {
        return await this.updateReservation(id, { status: 'confirmed' });
    }
    
    async getReservationsByUser(userId) {
        return await this.getAll({ user_id: userId });
    }
    
    async getReservationsBySpot(spotId) {
        return await this.getAll({ spot_id: spotId });
    }
    
    async getReservationsByVehicle(vehicleId) {
        return await this.getAll({ vehicle_id: vehicleId });
    }
    
    async getReservationsByStatus(status) {
        return await this.getAll({ status: status });
    }
    
    async getActiveReservations() {
        return await this.getReservationsByStatus('confirmed');
    }
    
    async getPendingReservations() {
        return await this.getReservationsByStatus('pending');
    }
    
    async getReservationsByDateRange(startDate, endDate) {
        return await this.getAll({ 
            start_date: startDate, 
            end_date: endDate 
        });
    }
    
    async checkSpotAvailability(spotId, startDate, endDate) {
        return await this.request('GET', `/spots/${spotId}/availability?start=${startDate}&end=${endDate}`, null, false);
    }
}

const reservationService = new ReservationService();