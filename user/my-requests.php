<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Pickup Requests - EcoCharge</title>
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
                <h1>My Pickup Requests</h1>
                <p>Track and manage your battery disposal requests</p>
            </div>
            
            <div class="requests-filters">
                <button class="filter-btn active" onclick="filterRequests('all')">All</button>
                <button class="filter-btn" onclick="filterRequests('pending')">Pending</button>
                <button class="filter-btn" onclick="filterRequests('in-progress')">In Progress</button>
                <button class="filter-btn" onclick="filterRequests('completed')">Completed</button>
                <button class="filter-btn" onclick="filterRequests('cancelled')">Cancelled</button>
            </div>
            
            <div class="requests-list">
                <div class="request-card" data-status="completed">
                    <div class="request-header">
                        <span class="request-id">#REQ001234</span>
                        <span class="badge completed">Completed</span>
                    </div>
                    <div class="request-details">
                        <div class="detail-item">
                            <i class="fas fa-calendar"></i>
                            <span>Requested: Jan 15, 2026</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-truck"></i>
                            <span>Pickup Date: Jan 16, 2026</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-weight-hanging"></i>
                            <span>Quantity: 3.5 kg</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-battery-full"></i>
                            <span>Type: Mixed Batteries</span>
                        </div>
                    </div>
                    <div class="request-footer">
                        <span class="points-earned"><i class="fas fa-coins"></i> Earned: 350 points</span>
                        <button class="btn-small" onclick="viewRequest('REQ001234')">View Details</button>
                    </div>
                </div>
                
                <div class="request-card" data-status="in-progress">
                    <div class="request-header">
                        <span class="request-id">#REQ001235</span>
                        <span class="badge in-progress">In Progress</span>
                    </div>
                    <div class="request-details">
                        <div class="detail-item">
                            <i class="fas fa-calendar"></i>
                            <span>Requested: Jan 18, 2026</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-truck"></i>
                            <span>Pickup Date: Jan 19, 2026</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-weight-hanging"></i>
                            <span>Quantity: 2.0 kg</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-battery-full"></i>
                            <span>Type: Lithium-ion</span>
                        </div>
                    </div>
                    <div class="request-footer">
                        <span class="points-earned"><i class="fas fa-coins"></i> Estimated: 200 points</span>
                        <button class="btn-small" onclick="trackRequest('REQ001235')">Track Status</button>
                    </div>
                </div>
                
                <div class="request-card" data-status="pending">
                    <div class="request-header">
                        <span class="request-id">#REQ001236</span>
                        <span class="badge pending">Pending</span>
                    </div>
                    <div class="request-details">
                        <div class="detail-item">
                            <i class="fas fa-calendar"></i>
                            <span>Requested: Today</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-truck"></i>
                            <span>Pickup Date: Jan 20, 2026</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-weight-hanging"></i>
                            <span>Quantity: 4.0 kg</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-battery-full"></i>
                            <span>Type: Lead Acid</span>
                        </div>
                    </div>
                    <div class="request-footer">
                        <span class="points-earned"><i class="fas fa-coins"></i> Estimated: 400 points</span>
                        <button class="btn-small btn-outline" onclick="cancelRequest('REQ001236')">Cancel Request</button>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <div id="footer-placeholder"></div>
    
    <script src="../js/script.js"></script>
    <script src="../js/role-redirect.js"></script>
    <script>
        function filterRequests(status) {
            const cards = document.querySelectorAll('.request-card');
            cards.forEach(card => {
                if (status === 'all' || card.dataset.status === status) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Update active button style
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
        }
        
        function viewRequest(id) {
            alert(`Viewing details for request ${id}`);
        }
        
        function trackRequest(id) {
            alert(`Tracking request ${id}`);
        }
        
        function cancelRequest(id) {
            if (confirm('Are you sure you want to cancel this pickup request?')) {
                alert(`Request ${id} has been cancelled`);
                location.reload();
            }
        }
    </script>
</body>
</html>