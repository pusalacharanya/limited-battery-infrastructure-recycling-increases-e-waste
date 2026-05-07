// Map integration for center locations
function initMap() {
    // This function would initialize Google Maps or similar mapping service
    console.log('Map initialized');
    
    // Default center coordinates (Noida, India)
    const defaultLocation = { lat: 28.5355, lng: 77.3910 };
    
    // In production, you would integrate Google Maps API here
    // For now, we'll show a placeholder
    const mapElement = document.getElementById('mapContainer');
    if (mapElement) {
        mapElement.innerHTML = `
            <div class="map-placeholder active">
                <i class="fas fa-map-marked-alt"></i>
                <p>Interactive Map View</p>
                <small>Showing recycling centers in Noida region</small>
                <div class="map-markers">
                    <div class="marker">📍 Center 1</div>
                    <div class="marker">📍 Center 2</div>
                    <div class="marker">📍 Center 3</div>
                </div>
            </div>
        `;
    }
}

// Get user's current location
function getUserLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const userLocation = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };
                console.log('User location:', userLocation);
                // Update map to show nearest centers
                showNearestCenters(userLocation);
            },
            function(error) {
                console.error('Geolocation error:', error);
                alert('Unable to get your location. Please enable location services.');
            }
        );
    } else {
        alert('Geolocation is not supported by your browser');
    }
}

// Show nearest recycling centers
function showNearestCenters(userLocation) {
    // This would calculate distances and display nearest centers
    console.log('Showing centers near:', userLocation);
}

// Calculate distance between two coordinates
function calculateDistance(lat1, lon1, lat2, lon2) {
    const R = 6371; // Earth's radius in km
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
              Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
              Math.sin(dLon/2) * Math.sin(dLon/2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    return R * c;
}

// Initialize map when page loads
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('mapContainer')) {
        initMap();
    }
});