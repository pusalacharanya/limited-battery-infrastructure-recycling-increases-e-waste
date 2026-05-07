<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile - EcoCharge</title>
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
                <h1>Admin Profile</h1>
                <p>Manage your account information and preferences</p>
            </div>
            
            <div class="profile-container">
                <div class="profile-card">
                    <div class="profile-avatar">
                        <i class="fas fa-user-shield"></i>
                        <button class="btn-small" onclick="changePhoto()">Change Photo</button>
                    </div>
                    
                    <form id="adminProfileForm" class="profile-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" value="Admin User" required>
                            </div>
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" value="admin@ecocharge.com" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" value="+91 98765 43210" required>
                            </div>
                            <div class="form-group">
                                <label>Department</label>
                                <input type="text" value="Platform Administration">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Role</label>
                            <input type="text" value="Super Administrator" disabled>
                        </div>
                        
                        <div class="form-group">
                            <label>Permissions</label>
                            <div class="permissions-grid">
                                <label class="checkbox"><input type="checkbox" checked> User Management</label>
                                <label class="checkbox"><input type="checkbox" checked> Center Management</label>
                                <label class="checkbox"><input type="checkbox" checked> Report Generation</label>
                                <label class="checkbox"><input type="checkbox" checked> System Settings</label>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                            <button type="button" class="btn btn-outline">Cancel</button>
                        </div>
                    </form>
                </div>
                
                <div class="security-card">
                    <h3>Security Settings</h3>
                    <form id="adminPasswordForm">
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" placeholder="Enter current password">
                        </div>
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" placeholder="Enter new password">
                        </div>
                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <input type="password" placeholder="Confirm new password">
                        </div>
                        <button type="submit" class="btn btn-primary">Change Password</button>
                    </form>
                    
                    <div class="two-factor">
                        <h4>Two-Factor Authentication</h4>
                        <p>Add an extra layer of security to your account</p>
                        <button class="btn btn-outline" onclick="enable2FA()">Enable 2FA</button>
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
            alert('Open file picker for photo upload');
        }
        
        function enable2FA() {
            alert('Two-factor authentication setup initiated');
        }
        
        document.getElementById('adminProfileForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Profile updated successfully!');
        });
        
        document.getElementById('adminPasswordForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Password changed successfully!');
        });
    </script>
</body>
</html>