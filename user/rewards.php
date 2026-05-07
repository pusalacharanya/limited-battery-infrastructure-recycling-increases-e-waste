<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Rewards - EcoCharge</title>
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
                <h1>My Rewards</h1>
                <p>Redeem your EcoPoints for exciting rewards</p>
            </div>
            
            <div class="points-summary">
                <div class="points-card">
                    <i class="fas fa-coins"></i>
                    <div class="points-info">
                        <h3>Total EcoPoints</h3>
                        <p class="points-number">2,450</p>
                    </div>
                </div>
                <div class="points-card">
                    <i class="fas fa-chart-line"></i>
                    <div class="points-info">
                        <h3>Lifetime Points Earned</h3>
                        <p class="points-number">3,800</p>
                    </div>
                </div>
                <div class="points-card">
                    <i class="fas fa-trophy"></i>
                    <div class="points-info">
                        <h3>Current Level</h3>
                        <p class="points-number">Gold</p>
                    </div>
                </div>
            </div>
            
            <div class="rewards-section">
                <h2>Available Rewards</h2>
                <div class="rewards-grid">
                    <div class="reward-card">
                        <div class="reward-icon">
                            <i class="fas fa-mug-hot"></i>
                        </div>
                        <h4>Recycled Notebook</h4>
                        <p>Notebook made from recycled paper</p>
                        <div class="reward-points">500 Points</div>
                        <button class="btn-primary btn-small" onclick="redeemReward('Notebook')">Redeem</button>
                    </div>
                    
                    <div class="reward-card">
                        <div class="reward-icon">
                            <i class="fas fa-tree"></i>
                        </div>
                        <h4>Plant a Tree</h4>
                        <p>We'll plant a tree in your name</p>
                        <div class="reward-points">1,000 Points</div>
                        <button class="btn-primary btn-small" onclick="redeemReward('Tree')">Redeem</button>
                    </div>
                    
                    <div class="reward-card">
                        <div class="reward-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h4>₹500 Voucher</h4>
                        <p>Amazon/Flipkart gift card</p>
                        <div class="reward-points">2,500 Points</div>
                        <button class="btn-primary btn-small" onclick="redeemReward('Voucher')">Redeem</button>
                    </div>
                    
                    <div class="reward-card">
                        <div class="reward-icon">
                            <i class="fas fa-charging-station"></i>
                        </div>
                        <h4>Portable Charger</h4>
                        <p>Eco-friendly power bank</p>
                        <div class="reward-points">3,000 Points</div>
                        <button class="btn-primary btn-small" onclick="redeemReward('Charger')">Redeem</button>
                    </div>
                </div>
            </div>
            
            <div class="points-history">
                <h2>Points History</h2>
                <table class="data-table">
                    <thead>
                        <tr><th>Date</th><th>Activity</th><th>Points Earned</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Jan 15, 2026</td><td>Battery Pickup - 3.5 kg</td><td>+350</td><td>Completed</td></tr>
                        <tr><td>Jan 10, 2026</td><td>Referred a Friend</td><td>+500</td><td>Completed</td></tr>
                        <tr><td>Jan 5, 2026</td><td>Battery Drop-off</td><td>+200</td><td>Completed</td></tr>
                        <tr><td>Dec 28, 2025</td><td>Redeemed - Notebook</td><td>-500</td><td>Redeemed</td></tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <div id="footer-placeholder"></div>
    
    <script src="../js/script.js"></script>
    <script src="../js/role-redirect.js"></script>
    <script>
        function redeemReward(item) {
            if (confirm(`Redeem ${item} for the points shown?`)) {
                alert(`Successfully redeemed ${item}! You will receive confirmation shortly.`);
            }
        }
    </script>
</body>
</html>