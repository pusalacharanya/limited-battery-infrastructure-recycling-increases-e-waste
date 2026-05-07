<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Requests - Admin Panel</title>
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
                <h1>Manage Pickup Requests</h1>
                <p>Assign and track all pickup requests</p>
            </div>
            
            <div class="requests-filters">
                <button class="filter-btn active">All Requests</button>
                <button class="filter-btn">Pending Assignment</button>
                <button class="filter-btn">In Progress</button>
                <button class="filter-btn">Completed</button>
            </div>
            
            <div class="requests-table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Request ID</th>
                            <th>User</th>
                            <th>Pickup Address</th>
                            <th>Battery Type</th>
                            <th>Quantity</th>
                            <th>Requested Date</th>
                            <th>Status</th>
                            <th>Assigned Agent</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#REQ001</td>
                            <td>Rahul Sharma</td>
                            <td>Sector 62, Noida</td>
                            <td>Mixed</td>
                            <td>3.5 kg</td>
                            <td>Jan 15, 2026</td>
                            <td><span class="badge completed">Completed</span></td>
                            <td>Amit Singh</td>
                            <td><button class="btn-small" onclick="viewRequest('REQ001')">View</button></td>
                        </tr>
                        <tr>
                            <td>#REQ002</td>
                            <td>Priya Mehta</td>
                            <td>Sector 18, Noida</td>
                            <td>Lithium-ion</td>
                            <td>2.0 kg</td>
                            <td>Jan 18, 2026</td>
                            <td><span class="badge in-progress">In Progress</span></td>
                            <td>
                                <select onchange="assignAgent('REQ002', this.value)">
                                    <option>Select Agent</option>
                                    <option>Amit Singh</option>
                                    <option>Raj Kumar</option>
                                </select>
                             </td>
                            <td><button class="btn-small" onclick="viewRequest('REQ002')">View</button></td>
                        </tr>
                        <tr>
                            <td>#REQ003</td>
                            <td>Suresh Kumar</td>
                            <td>Sector 15, Noida</td>
                            <td>Lead Acid</td>
                            <td>4.0 kg</td>
                            <td>Jan 20, 2026</td>
                            <td><span class="badge pending">Pending</span></td>
                            <td>
                                <select onchange="assignAgent('REQ003', this.value)">
                                    <option>Select Agent</option>
                                    <option>Amit Singh</option>
                                    <option>Raj Kumar</option>
                                </select>
                             </td>
                            <td><button class="btn-small" onclick="viewRequest('REQ003')">View</button></td>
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
        function viewRequest(requestId) {
            alert(`Viewing request: ${requestId}`);
        }
        
        function assignAgent(requestId, agentName) {
            if (agentName !== 'Select Agent') {
                alert(`Assigned ${agentName} to request ${requestId}`);
            }
        }
    </script>
</body>
</html>