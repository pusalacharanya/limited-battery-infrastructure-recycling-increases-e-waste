<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assigned Pickups - Agent Portal</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div id="header-placeholder"></div>
    
    <div class="dashboard-container">
        <div class="sidebar" id="agent-sidebar"></div>
        
        <main class="dashboard-main">
            <div class="dashboard-header">
                <h1>My Assigned Pickups</h1>
                <p>View and manage your pickup assignments</p>
            </div>
            
            <div class="pickups-list">
                <div class="pickup-card">
                    <div class="pickup-header">
                        <span class="pickup-id">#PICKUP001</span>
                        <span class="badge in-progress">In Progress</span>
                    </div>
                    <div class="pickup-details">
                        <div class="detail-row">
                            <i class="fas fa-user"></i>
                            <span>Rahul Sharma</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-phone"></i>
                            <span>+91 98765 43210</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>123 Green Street, Sector 62, Noida</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-battery-full"></i>
                            <span>Mixed Batteries - 3.5 kg</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-calendar"></i>
                            <span>Pickup: Jan 19, 2026 | 9:00 AM - 11:00 AM</span>
                        </div>
                    </div>
                    <div class="pickup-actions">
                        <button class="btn-primary btn-small" onclick="navigateToPickup()">Navigate</button>
                        <button class="btn-outline btn-small" onclick="markAsCollected('PICKUP001')">Mark Collected</button>
                        <button class="btn-outline btn-small" onclick="contactUser()">Contact User</button>
                    </div>
                </div>
                
                <div class="pickup-card">
                    <div class="pickup-header">
                        <span class="pickup-id">#PICKUP002</span>
                        <span class="badge pending">Not Started</span>
                    </div>
                    <div class="pickup-details">
                        <div class="detail-row">
                            <i class="fas fa-user"></i>
                            <span>Priya Mehta</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-phone"></i>
                            <span>+91 98765 43211</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>45 Park Avenue, Sector 18, Noida</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-battery-full"></i>
                            <span>Lithium-ion - 2.0 kg</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-calendar"></i>
                            <span>Pickup: Jan 20, 2026 | 11:00 AM - 1:00 PM</span>
                        </div>
                    </div>
                    <div class="pickup-actions">
                        <button class="btn-primary btn-small" onclick="navigateToPickup()">Navigate</button>
                        <button class="btn-outline btn-small" onclick="markAsCollected('PICKUP002')">Mark Collected</button>
                        <button class="btn-outline btn-small" onclick="contactUser()">Contact User</button>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <div id="footer-placeholder"></div>
    
    <script src="../js/script.js"></script>
    <script src="../js/role-redirect.js"></script>
    <script>
        function navigateToPickup() {
            alert('Opening Google Maps for navigation');
        }
        
        function markAsCollected(id) {
            alert(`Pickup ${id} marked as collected`);
        }
        
        function contactUser() {
            alert('Calling user...');
        }
    </script>
</body>
</html>