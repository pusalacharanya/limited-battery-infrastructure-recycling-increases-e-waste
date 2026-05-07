<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Pickup - EcoCharge</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div id="header-placeholder"></div>
    
    <div class="dashboard-container">
        <div class="sidebar" id="sidebar"></div>
        
        <main class="dashboard-main">
            <div class="dashboard-header">
                <h1>Schedule Battery Pickup</h1>
                <p>Book free doorstep collection for your used batteries</p>
            </div>
            
            <div class="schedule-container">
                <div class="schedule-form-card">
                    <h3>Pickup Details</h3>
                    <form id="scheduleForm">
                        <div class="form-group">
                            <label>Pickup Address</label>
                            <textarea rows="3" placeholder="Enter complete address" required>123 Green Street, Sector 62, Noida, UP - 201301</textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>City</label>
                                <input type="text" value="Noida" required>
                            </div>
                            <div class="form-group">
                                <label>PIN Code</label>
                                <input type="text" value="201301" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Battery Type</label>
                            <select required>
                                <option value="">Select battery type</option>
                                <option>Household Batteries (AA, AAA, C, D)</option>
                                <option>Lithium-ion Batteries</option>
                                <option>Lead Acid Batteries</option>
                                <option>Nickel-Cadmium Batteries</option>
                                <option>Mixed Battery Types</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Estimated Quantity (kg)</label>
                            <input type="number" step="0.5" placeholder="Approximate weight in kg" required>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Preferred Date</label>
                                <input type="date" id="pickupDate" required>
                            </div>
                            <div class="form-group">
                                <label>Preferred Time Slot</label>
                                <select required>
                                    <option>9:00 AM - 11:00 AM</option>
                                    <option>11:00 AM - 1:00 PM</option>
                                    <option>2:00 PM - 4:00 PM</option>
                                    <option>4:00 PM - 6:00 PM</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Special Instructions (Optional)</label>
                            <textarea rows="2" placeholder="Any specific instructions for the collection agent"></textarea>
                        </div>
                        
                        <div class="points-info">
                            <i class="fas fa-coins"></i>
                            <p>You'll earn <strong>150 EcoPoints</strong> for this pickup! (Based on estimated quantity)</p>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block">Confirm Pickup</button>
                    </form>
                </div>
                
                <div class="schedule-info-card">
                    <h3>What to Expect</h3>
                    <div class="info-step">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <h4>Free Doorstep Collection</h4>
                            <p>No charges for pickup service</p>
                        </div>
                    </div>
                    <div class="info-step">
                        <i class="fas fa-shield-alt"></i>
                        <div>
                            <h4>Safe Handling</h4>
                            <p>Professionally trained agents</p>
                        </div>
                    </div>
                    <div class="info-step">
                        <i class="fas fa-recycle"></i>
                        <div>
                            <h4>Eco-Friendly Disposal</h4>
                            <p>100% responsible recycling</p>
                        </div>
                    </div>
                    <div class="info-step">
                        <i class="fas fa-gift"></i>
                        <div>
                            <h4>Reward Points</h4>
                            <p>Earn points for every pickup</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <div id="footer-placeholder"></div>
    
    <script src="../js/script.js"></script>
    <script src="../js/role-redirect.js"></script>
    <script src="../js/form.js"></script>
    <script>
        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('pickupDate').min = today;
        
        document.getElementById('scheduleForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Pickup scheduled successfully! You will receive a confirmation SMS/Email shortly.');
            window.location.href = 'my-requests.html';
        });
    </script>
</body>
</html>