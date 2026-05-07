<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partner Profile - EcoCharge</title>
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
                <h1>Partner Profile</h1>
                <p>Manage your recycling center profile</p>
            </div>
            
            <div class="profile-container">
                <div class="profile-card">
                    <div class="profile-avatar">
                        <i class="fas fa-industry"></i>
                        <button class="btn-small" onclick="changeLogo()">Change Logo</button>
                    </div>
                    
                    <form id="partnerProfileForm" class="profile-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Company Name</label>
                                <input type="text" value="GreenTech Recycling" required>
                            </div>
                            <div class="form-group">
                                <label>Registration Number</label>
                                <input type="text" value="GSTIN: 09ABCDE1234F1Z" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" value="contact@greentech.com" required>
                            </div>
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" value="+91 98765 43210" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Center Address</label>
                            <textarea rows="3">Plot No. 45, Industrial Area, Sector 62, Noida, UP - 201301</textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>City</label>
                                <input type="text" value="Noida">
                            </div>
                            <div class="form-group">
                                <label>PIN Code</label>
                                <input type="text" value="201301">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Battery Types Accepted</label>
                            <div class="checkbox-group">
                                <label><input type="checkbox" checked> Household Batteries</label>
                                <label><input type="checkbox" checked> Lithium-ion</label>
                                <label><input type="checkbox" checked> Lead Acid</label>
                                <label><input type="checkbox"> Nickel-Cadmium</label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Business Hours</label>
                            <input type="text" value="Monday - Saturday: 9:00 AM - 7:00 PM">
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                            <button type="button" class="btn btn-outline">Cancel</button>
                        </div>
                    </form>
                </div>
                
                <div class="bank-details-card">
                    <h3>Bank Account Details</h3>
                    <form id="bankDetailsForm">
                        <div class="form-group">
                            <label>Account Holder Name</label>
                            <input type="text" value="GreenTech Recycling Pvt Ltd">
                        </div>
                        <div class="form-group">
                            <label>Bank Name</label>
                            <input type="text" value="State Bank of India">
                        </div>
                        <div class="form-group">
                            <label>Account Number</label>
                            <input type="text" value="XXXXXXXXXX1234">
                        </div>
                        <div class="form-group">
                            <label>IFSC Code</label>
                            <input type="text" value="SBIN0001234">
                        </div>
                        <button type="submit" class="btn btn-primary">Update Bank Details</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
    
    <div id="footer-placeholder"></div>
    
    <script src="../js/script.js"></script>
    <script src="../js/role-redirect.js"></script>
    <script>
        function changeLogo() {
            alert('Upload company logo');
        }
        
        document.getElementById('partnerProfileForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Profile updated successfully!');
        });
        
        document.getElementById('bankDetailsForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Bank details updated successfully!');
        });
    </script>
</body>
</html>