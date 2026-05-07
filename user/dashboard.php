<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - EcoCharge</title>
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
                <h1>Welcome back, John!</h1>
                <p>Track your recycling impact</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-recycle"></i>
                    <div class="stat-info">
                        <h3>Total Pickups</h3>
                        <p class="stat-number">12</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-coins"></i>
                    <div class="stat-info">
                        <h3>EcoPoints</h3>
                        <p class="stat-number">2,450</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-leaf"></i>
                    <div class="stat-info">
                        <h3>CO₂ Saved</h3>
                        <p class="stat-number">85 kg</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-trophy"></i>
                    <div class="stat-info">
                        <h3>Badges Earned</h3>
                        <p class="stat-number">3</p>
                    </div>
                </div>
            </div>
            
            <div class="recent-activity">
                <h2>Recent Activity</h2>
                <div class="activity-list">
                    <div class="activity-item">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <p>Pickup completed - Sector 62 Center</p>
                            <small>2 days ago • Earned 150 points</small>
                        </div>
                    </div>
                    <div class="activity-item">
                        <i class="fas fa-calendar"></i>
                        <div>
                            <p>New pickup scheduled for tomorrow</p>
                            <small>1 day ago • 10:30 AM</small>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <div id="footer-placeholder"></div>
    
    <script src="../js/script.js"></script>
    <script src="../js/role-redirect.js"></script>
</body>
</html>