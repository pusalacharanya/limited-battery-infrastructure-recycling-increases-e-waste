<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Admin Panel</title>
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
                <h1>Analytics & Reports</h1>
                <p>Platform insights and environmental impact metrics</p>
            </div>
            
            <div class="report-filters">
                <select id="reportType">
                    <option>Monthly Report</option>
                    <option>Quarterly Report</option>
                    <option>Yearly Report</option>
                </select>
                <select id="reportYear">
                    <option>2026</option>
                    <option>2025</option>
                    <option>2024</option>
                </select>
                <button class="btn btn-primary" onclick="generateReport()">Generate Report</button>
                <button class="btn btn-outline" onclick="exportReport()">Export PDF</button>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-recycle"></i>
                    <div class="stat-info">
                        <h3>Total Recycled</h3>
                        <p class="stat-number">12,580 kg</p>
                        <small>+32% from last month</small>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <div class="stat-info">
                        <h3>Active Users</h3>
                        <p class="stat-number">2,847</p>
                        <small>+18% growth</small>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-tree"></i>
                    <div class="stat-info">
                        <h3>CO₂ Saved</h3>
                        <p class="stat-number">45,200 kg</p>
                        <small>Equivalent to 2,500 trees</small>
                    </div>
                </div>
            </div>
            
            <div class="chart-container">
                <h3>Monthly Recycling Trends</h3>
                <div class="chart-placeholder">
                    <canvas id="recyclingChart" width="800" height="300"></canvas>
                    <p class="chart-note">Chart showing recycling data for 2026</p>
                </div>
            </div>
            
            <div class="report-details">
                <h3>Top Performing Centers</h3>
                <table class="data-table">
                    <thead>
                        <tr><th>Center Name</th><th>Batteries Recycled</th><th>Revenue Generated</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>GreenBin Recycling Hub</td><td>3,250 kg</td><td>₹1,62,500</td></tr>
                        <tr><td>EcoPoints Collection</td><td>2,890 kg</td><td>₹1,44,500</td></tr>
                        <tr><td>Battery Cycle Recyclers</td><td>2,450 kg</td><td>₹1,22,500</td></tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <div id="footer-placeholder"></div>
    
    <script src="../js/script.js"></script>
    <script src="../js/role-redirect.js"></script>
    <script>
        function generateReport() {
            alert('Generating report...');
        }
        
        function exportReport() {
            alert('Exporting report as PDF...');
        }
    </script>
</body>
</html>