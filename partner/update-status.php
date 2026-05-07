<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Status - Partner Portal</title>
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
                <h1>Update Request Status</h1>
                <p>Update the status of recycling requests</p>
            </div>
            
            <div class="update-form-container">
                <form id="updateStatusForm">
                    <div class="form-group">
                        <label>Request ID</label>
                        <input type="text" placeholder="Enter Request ID" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Current Status</label>
                        <select required>
                            <option>Select Status</option>
                            <option>Received at Center</option>
                            <option>Processing</option>
                            <option>Quality Check</option>
                            <option>Recycling Complete</option>
                            <option>Ready for Disposal</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Update Notes</label>
                        <textarea rows="4" placeholder="Add any additional notes about the processing"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Upload Proof (Optional)</label>
                        <input type="file">
                    </div>
                    
                    <div class="form-group">
                        <label>Expected Completion Date</label>
                        <input type="date">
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
        document.getElementById('updateStatusForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Status updated successfully!');
        });
    </script>
</body>
</html>