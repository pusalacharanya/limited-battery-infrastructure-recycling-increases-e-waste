<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partner Dashboard - EcoCharge</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div id="header-placeholder"></div>
    
    <div class="dashboard-container">
        <div class="sidebar" id="partner-sidebar"></div>
        
        <main class="dashboard-main">
            <div class="dashboard-header">
                <h1>Partner Dashboard</h1>
                <p>Welcome, GreenTech Recycling</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-recycle"></i>
                    <div class="stat-info">
                        <h3>Batteries Recycled</h3>
                        <p class="stat-number">3,250 kg</p>
                        <small>This month</small>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-rupee-sign"></i>
                    <div class="stat-info">
                        <h3>Revenue</h3>
                        <p class="stat-number">₹1,62,500</p>
                        <small>+15% growth</small>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-tasks"></i>
                    <div class="stat-info">
                        <h3>Pending Requests</h3>
                        <p class="stat-number">8</p>
                        <small>Awaiting processing</small>
                    </div>
                </div>
            </div>
            
            <div class="partner-sections">
                <div class="section">
                    <h2>Recent Recycling Requests</h2>
                    <table class="data-table">
                        <thead>
                            <tr><th>Request ID</th><th>User</th><th>Quantity</th><th>Date</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>#REQ001</td><td>Rahul Sharma</td><td>3.5 kg</td><td>Jan 15</td><td><span class="badge completed">Processed</span></td><td><button class="btn-small">View</button></td></tr>
                            <tr><td>#REQ002</td><td>Priya Mehta</td><td>2.0 kg</td><td>Jan 18</td><td><span class="badge in-progress">Processing</span></td><td><button class="btn-small">Update</button></td></tr>
                            <tr><td>#REQ003</td><td>Suresh Kumar</td><td>4.0 kg</td><td>Jan 20</td><td><span class="badge pending">Pending</span></td><td><button class="btn-small">Process</button></td></tr>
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