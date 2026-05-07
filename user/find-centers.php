<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Recycling Centers - EcoCharge</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div id="header-placeholder"></div>
    
    <div class="dashboard-container">
        <div class="sidebar" id="sidebar"></div>
        
        <main class="dashboard-main">
            <div class="dashboard-header">
                <h1>Find Recycling Centers</h1>
                <p>Locate the nearest battery recycling center</p>
            </div>
            
            <div class="search-bar">
                <input type="text" id="locationSearch" placeholder="Enter your city, pincode or location..." class="search-input">
                <button class="btn btn-primary" onclick="searchCenters()">
                    <i class="fas fa-search"></i> Search
                </button>
                <button class="btn btn-outline" onclick="getCurrentLocation()">
                    <i class="fas fa-location-dot"></i> Use My Location
                </button>
            </div>
            
            <div class="centers-container">
                <div class="map-container" id="mapContainer">
                    <div class="map-placeholder">
                        <i class="fas fa-map"></i>
                        <p>Interactive Map View</p>
                        <small>Showing centers near you</small>
                    </div>
                </div>
                
                <div class="centers-list">
                    <h3>Nearby Centers (8 found)</h3>
                    
                    <div class="center-card">
                        <div class="center-info">
                            <h4>GreenBin Recycling Hub</h4>
                            <p><i class="fas fa-location-dot"></i> Sector 62, Noida - 2.5 km away</p>
                            <p><i class="fas fa-phone"></i> +91 98765 43211</p>
                            <p><i class="fas fa-clock"></i> Open: 9 AM - 7 PM (Mon-Sat)</p>
                            <div class="center-badges">
                                <span class="badge">Household Batteries</span>
                                <span class="badge">Lithium-ion</span>
                                <span class="badge">Lead Acid</span>
                            </div>
                        </div>
                        <div class="center-actions">
                            <button class="btn btn-primary btn-small" onclick="getDirections(1)">Get Directions</button>
                            <button class="btn btn-outline btn-small" onclick="schedulePickup(1)">Schedule Pickup</button>
                        </div>
                    </div>
                    
                    <div class="center-card">
                        <div class="center-info">
                            <h4>EcoPoints Collection Center</h4>
                            <p><i class="fas fa-location-dot"></i> Sector 18, Noida - 3.8 km away</p>
                            <p><i class="fas fa-phone"></i> +91 98765 43212</p>
                            <p><i class="fas fa-clock"></i> Open: 10 AM - 8 PM (All Days)</p>
                            <div class="center-badges">
                                <span class="badge">All Battery Types</span>
                                <span class="badge">Free Pickup</span>
                            </div>
                        </div>
                        <div class="center-actions">
                            <button class="btn btn-primary btn-small" onclick="getDirections(2)">Get Directions</button>
                            <button class="btn btn-outline btn-small" onclick="schedulePickup(2)">Schedule Pickup</button>
                        </div>
                    </div>
                    
                    <div class="center-card">
                        <div class="center-info">
                            <h4>Battery Cycle Recyclers</h4>
                            <p><i class="fas fa-location-dot"></i> Sector 15, Noida - 4.2 km away</p>
                            <p><i class="fas fa-phone"></i> +91 98765 43213</p>
                            <p><i class="fas fa-clock"></i> Open: 9 AM - 6 PM (Mon-Fri)</p>
                            <div class="center-badges">
                                <span class="badge">Industrial Batteries</span>
                                <span class="badge">EV Batteries</span>
                            </div>
                        </div>
                        <div class="center-actions">
                            <button class="btn btn-primary btn-small" onclick="getDirections(3)">Get Directions</button>
                            <button class="btn btn-outline btn-small" onclick="schedulePickup(3)">Schedule Pickup</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <div id="footer-placeholder"></div>
    
    <script src="../js/script.js"></script>
    <script src="../js/role-redirect.js"></script>
    <script src="../js/map.js"></script>
    <script>
        function searchCenters() {
            const location = document.getElementById('locationSearch').value;
            alert(`Searching for centers near: ${location}`);
        }
        
        function getCurrentLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    alert(`Found your location! Latitude: ${position.coords.latitude}, Longitude: ${position.coords.longitude}`);
                });
            } else {
                alert("Geolocation is not supported by this browser.");
            }
        }
        
        function getDirections(centerId) {
            alert(`Getting directions to center ${centerId}`);
        }
        
        function schedulePickup(centerId) {
            window.location.href = 'schedule-pickup.html';
        }
    </script>
</body>
</html>