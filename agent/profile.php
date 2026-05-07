<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Profile - EcoCharge</title>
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
                <h1>Agent Profile</h1>
                <p>Manage your collection agent profile</p>
            </div>
            
            <div class="profile-container">
                <div class="profile-card">
                    <div class="profile-avatar">
                        <i class="fas fa-user-circle"></i>
                        <button class="btn-small" onclick="changePhoto()">Change Photo</button>
                    </div>
                    
                    <form id="agentProfileForm" class="profile-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" value="Amit Singh" required>
                            </div>
                            <div class="form-group">
                                <label>Employee ID</label>
                                <input type="text" value="AG001234" disabled>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" value="amit.singh@ecocharge.com" required>
                            </div>
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" value="+91 98765 43210" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Date of Birth</label>
                                <input type="date" value="1990-05-15">
                            </div>
                            <div class="form-group">
                                <label>Blood Group</label>
                                <select>
                                    <option>A+</option>
                                    <option selected>B+</option>
                                    <option>O+</option>
                                    <option>AB+</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Residential Address</label>
                            <textarea rows="3">H No. 123, Green Apartments, Sector 62, Noida, UP - 201301</textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Aadhar Number</label>
                                <input type="text" value="XXXX-XXXX-1234">
                            </div>
                            <div class="form-group">
                                <label>PAN Number</label>
                                <input type="text" value="ABCDE1234F">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Vehicle Details</label>
                            <input type="text" value="Honda Activa - DL 5S AB 1234">
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                            <button type="button" class="btn btn-outline">Cancel</button>
                        </div>
                    </form>
                </div>
                
                <div class="performance-card">
                    <h3>Performance Metrics</h3>
                    <div class="metric">
                        <span>Completion Rate</span>
                        <div class="progress-bar">
                            <div class="progress" style="width: 95%"></div>
                        </div>
                        <span class="metric-value">95%</span>
                    </div>
                    <div class="metric">
                        <span>On-Time Delivery</span>
                        <div class="progress-bar">
                            <div class="progress" style="width: 92%"></div>
                        </div>
                        <span class="metric-value">92%</span>
                    </div>
                    <div class="metric">
                        <span>Customer Rating</span>
                        <div class="progress-bar">
                            <div class="progress" style="width: 96%"></div>
                        </div>
                        <span class="metric-value">4.8 ★</span>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <div id="footer-placeholder"></div>
    
    <script src="../js/script.js"></script>
    <script src="../js/role-redirect.js"></script>
    <script>
        function changePhoto() {
            alert('Upload profile photo');
        }
        
        document.getElementById('agentProfileForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Profile updated successfully!');
        });
    </script>
</body>
</html>