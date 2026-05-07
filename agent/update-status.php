<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Pickup Status - Agent Portal</title>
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
                <h1>Update Pickup Status</h1>
                <p>Update the status of your assigned pickups</p>
            </div>
            
            <div class="update-form-container">
                <form id="statusUpdateForm">
                    <div class="form-group">
                        <label>Select Pickup Request</label>
                        <select required>
                            <option>#PICKUP001 - Rahul Sharma (In Progress)</option>
                            <option>#PICKUP002 - Priya Mehta (Not Started)</option>
                            <option>#PICKUP003 - Suresh Kumar (Not Started)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Update Status</label>
                        <select required>
                            <option>Select Status</option>
                            <option>Starting Pickup</option>
                            <option>En Route</option>
                            <option>Arrived at Location</option>
                            <option>Collected Batteries</option>
                            <option>Completed</option>
                            <option>Delayed</option>
                            <option>Cancelled</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Update Message</label>
                        <textarea rows="3" placeholder="Add update message for user"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Upload Photo (Optional)</label>
                        <input type="file">
                    </div>
                    
                    <div class="form-group">
                        <label>Actual Weight Collected (if different)</label>
                        <input type="number" step="0.1" placeholder="Weight in kg">
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Update Status</button>
                </form>
            </div>
        </main>
    </div>
    
    <div id="footer-placeholder"></div>
    
    <script src="../js/script.js"></script>
    <script src="../js/role-redirect.js"></script>
    <script>
        document.getElementById('statusUpdateForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Status updated successfully! User will be notified.');
        });
    </script>
</body>
</html>