<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Centers - Admin Panel</title>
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
                <h1>Manage Recycling Centers</h1>
                <p>Add, edit, or remove recycling centers</p>
            </div>
            
            <div class="admin-controls">
                <button class="btn btn-primary" onclick="addCenter()">
                    <i class="fas fa-plus"></i> Add New Center
                </button>
                <button class="btn btn-outline" onclick="exportData()">
                    <i class="fas fa-download"></i> Export Data
                </button>
            </div>
            
            <div class="centers-table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Center Name</th>
                            <th>Location</th>
                            <th>Contact</th>
                            <th>Battery Types</th>
                            <th>Rating</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#C001</td>
                            <td>GreenBin Recycling Hub</td>
                            <td>Sector 62, Noida</td>
                            <td>9876543210</td>
                            <td>All Types</td>
                            <td>4.8 ★</td>
                            <td><span class="badge active">Active</span></td>
                            <td>
                                <button class="icon-btn" onclick="editCenter('C001')"><i class="fas fa-edit"></i></button>
                                <button class="icon-btn" onclick="deleteCenter('C001')"><i class="fas fa-trash"></i></button>
                             </td>
                        </tr>
                        <tr>
                            <td>#C002</td>
                            <td>EcoPoints Collection</td>
                            <td>Sector 18, Noida</td>
                            <td>9876543211</td>
                            <td>Household, Li-ion</td>
                            <td>4.6 ★</td>
                            <td><span class="badge active">Active</span></td>
                            <td>
                                <button class="icon-btn" onclick="editCenter('C002')"><i class="fas fa-edit"></i></button>
                                <button class="icon-btn" onclick="deleteCenter('C002')"><i class="fas fa-trash"></i></button>
                             </td>
                        </tr>
                        <tr>
                            <td>#C003</td>
                            <td>Battery Cycle Recyclers</td>
                            <td>Sector 15, Noida</td>
                            <td>9876543212</td>
                            <td>Industrial, EV</td>
                            <td>4.9 ★</td>
                            <td><span class="badge active">Active</span></td>
                            <td>
                                <button class="icon-btn" onclick="editCenter('C003')"><i class="fas fa-edit"></i></button>
                                <button class="icon-btn" onclick="deleteCenter('C003')"><i class="fas fa-trash"></i></button>
                             </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <div id="footer-placeholder"></div>
    
    <script src="../js/script.js"></script>
    <script src="../js/role-redirect.js"></script>
    <script>
        function addCenter() {
            alert('Open add center form');
        }
        
        function editCenter(centerId) {
            alert(`Edit center: ${centerId}`);
        }
        
        function deleteCenter(centerId) {
            if (confirm(`Delete center ${centerId}?`)) {
                alert(`Center ${centerId} has been deleted`);
            }
        }
        
        function exportData() {
            alert('Exporting centers data...');
        }
    </script>
</body>
</html>