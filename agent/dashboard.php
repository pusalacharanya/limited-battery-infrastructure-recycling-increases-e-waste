<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Dashboard - EcoCharge</title>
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
                <h1>Agent Dashboard</h1>
                <p>Welcome, Amit Singh</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-tasks"></i>
                    <div class="stat-info">
                        <h3>Today's Pickups</h3>
                        <p class="stat-number">5</p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-check-circle"></i>
                    <div class="stat-info">
                        <h3>Completed (Week)</h3>
                        <p class="stat-number">18</p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-star"></i>
                    <div class="stat-info">
                        <h3>Rating</h3>
                        <p class="stat-number">4.8 ★</p>
                    </div>
                </div>
            </div>
            
            <div class="agent-sections">
                <div class="section">
                    <h2>Today's Schedule</h2>
                    <div class="schedule-list">
                        <div class="schedule-item">
                            <div class="schedule-time">9:00 AM</div>
                            <div class="schedule-info">
                                <p><strong>Rahul Sharma</strong> - Sector 62, Noida</p>
                                <p>Battery Type: Mixed | Qty: 3.5 kg</p>
                            </div>
                            <button class="btn-small" onclick="startPickup()">Start</button>
                        </div>
                        <div class="schedule-item">
                            <div class="schedule-time">11:00 AM</div>
                            <div class="schedule-info">
                                <p><strong>Priya Mehta</strong> - Sector 18, Noida</p>
                                <p>Battery Type: Lithium-ion | Qty: 2.0 kg</p>
                            </div>
                            <button class="btn-small" onclick="startPickup()">Start</button>
                        </div>
                        <div class="schedule-item">
                            <div class="schedule-time">2:00 PM</div>
                            <div class="schedule-info">
                                <p><strong>Suresh Kumar</strong> - Sector 15, Noida</p>
                                <p>Battery Type: Lead Acid | Qty: 4.0 kg</p>
                            </div>
                            <button class="btn-small" onclick="startPickup()">Start</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <div id="footer-placeholder"></div>
    
    <script src="../js/script.js"></script>
    <script src="../js/role-redirect.js"></script>
    <script>
        function startPickup() {
            alert('Starting pickup - navigation will open');
        }
    </script>
</body>
</html>