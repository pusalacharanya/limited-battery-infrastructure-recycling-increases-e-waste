<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recycling Requests - Partner Portal</title>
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
                <h1>Recycling Requests</h1>
                <p>Manage incoming battery recycling requests</p>
            </div>
            
            <div class="requests-list">
                <div class="request-card">
                    <div class="request-header">
                        <span class="request-id">#REQ001234</span>
                        <span class="badge pending">Pending Processing</span>
                    </div>
                    <div class="request-details">
                        <p><strong>User:</strong> Rahul Sharma</p>
                        <p><strong>Battery Type:</strong> Mixed Household Batteries</p>
                        <p><strong>Quantity:</strong> 3.5 kg</p>
                        <p><strong>Collection Date:</strong> Jan 16, 2026</p>
                        <p><strong>Delivery Status:</strong> Awaiting delivery to center</p>
                    </div>
                    <div class="request-actions">
                        <button class="btn-primary btn-small" onclick="processRequest('REQ001234')">Process Request</button>
                        <button class="btn-outline btn-small" onclick="viewDetails('REQ001234')">View Details</button>
                    </div>
                </div>
                
                <div class="request-card">
                    <div class="request-header">
                        <span class="request-id">#REQ001235</span>
                        <span class="badge in-progress">In Progress</span>
                    </div>
                    <div class="request-details">
                        <p><strong>User:</strong> Priya Mehta</p>
                        <p><strong>Battery Type:</strong> Lithium-ion</p>
                        <p><strong>Quantity:</strong> 2.0 kg</p>
                        <p><strong>Collection Date:</strong> Jan 19, 2026</p>
                        <p><strong>Delivery Status:</strong> Received at center</p>
                    </div>
                    <div class="request-actions">
                        <button class="btn-primary btn-small" onclick="completeRequest('REQ001235')">Mark Complete</button>
                        <button class="btn-outline btn-small" onclick="viewDetails('REQ001235')">View Details</button>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <div id="footer-placeholder"></div>
    
    <script src="../js/script.js"></script>
    <script src="../js/role-redirect.js"></script>
    <script>
        function processRequest(id) {
            alert(`Processing request ${id}`);
        }
        
        function completeRequest(id) {
            alert(`Request ${id} marked as complete`);
        }
        
        function viewDetails(id) {
            alert(`Viewing details for ${id}`);
        }
    </script>
</body>
</html>