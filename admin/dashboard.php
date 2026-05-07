<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - EcoCharge</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div id="header-placeholder"></div>
    
    <div class="dashboard-container">
        <div class="sidebar" id="admin-sidebar"></div>
        
        <main class="dashboard-main">
            <div class="dashboard-header">
                <h1>Admin Dashboard</h1>
                <p>Platform overview and analytics</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <div class="stat-info">
                        <h3>Total Users</h3>
                        <p class="stat-number">2,847</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-building"></i>
                    <div class="stat-info">
                        <h3>Partner Centers</h3>
                        <p class="stat-number">156</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-truck"></i>
                    <div class="stat-info">
                        <h3>Active Agents</h3>
                        <p class="stat-number">42</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-chart-line"></i>
                    <div class="stat-info">
                        <h3>Total Recycled</h3>
                        <p class="stat-number">12.5K kg</p>
                    </div>
                </div>
            </div>
            
            <div class="admin-sections">
                <div class="section">
                    <h2>Recent Requests</h2>
                    <table class="data-table">
                        <thead>
                            <tr><th>ID</th><th>User</th><th>Type</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <td>#REQ001</td><td>Rahul S.</td><td>Lithium</td><td><span class="badge pending">Pending</span></td><td><button class="btn-small">View</button></td></tr>
                            <td>#REQ002</td><td>Priya M.</td><td>Lead Acid</td><td><span class="badge completed">Completed</span></td><td><button class="btn-small">View</button></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    
    <div id="footer-placeholder"></div>
    
    <script src="../js/script.js"></script>
    <script src="../js/role-redirect.js"></script>
</body>
</html>