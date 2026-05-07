<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Panel</title>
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
                <h1>Manage Users</h1>
                <p>View, edit, and manage all platform users</p>
            </div>
            
            <div class="admin-controls">
                <div class="search-box">
                    <input type="text" placeholder="Search users by name, email, or phone..." id="searchUser">
                    <button onclick="searchUsers()"><i class="fas fa-search"></i></button>
                </div>
                <button class="btn btn-primary" onclick="addUser()">
                    <i class="fas fa-plus"></i> Add New User
                </button>
            </div>
            
            <div class="users-table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#U001</td>
                            <td><div class="user-cell"><i class="fas fa-user-circle"></i> Rahul Sharma</div></td>
                            <td>rahul@example.com</td>
                            <td>9876543210</td>
                            <td><span class="badge">User</span></td>
                            <td><span class="badge active">Active</span></td>
                            <td>Jan 01, 2026</td>
                            <td>
                                <button class="icon-btn" onclick="editUser('U001')"><i class="fas fa-edit"></i></button>
                                <button class="icon-btn" onclick="suspendUser('U001')"><i class="fas fa-ban"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#U002</td>
                            <td><div class="user-cell"><i class="fas fa-user-circle"></i> Priya Mehta</div></td>
                            <td>priya@example.com</td>
                            <td>9876543211</td>
                            <td><span class="badge">User</span></td>
                            <td><span class="badge active">Active</span></td>
                            <td>Jan 05, 2026</td>
                            <td>
                                <button class="icon-btn" onclick="editUser('U002')"><i class="fas fa-edit"></i></button>
                                <button class="icon-btn" onclick="suspendUser('U002')"><i class="fas fa-ban"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#U003</td>
                            <td><div class="user-cell"><i class="fas fa-building"></i> GreenTech Recycling</div></td>
                            <td>contact@greentech.com</td>
                            <td>9876543212</td>
                            <td><span class="badge partner">Partner</span></td>
                            <td><span class="badge active">Active</span></td>
                            <td>Jan 10, 2026</td>
                            <td>
                                <button class="icon-btn" onclick="editUser('U003')"><i class="fas fa-edit"></i></button>
                                <button class="icon-btn" onclick="suspendUser('U003')"><i class="fas fa-ban"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#U004</td>
                            <td><div class="user-cell"><i class="fas fa-truck"></i> Amit Singh</div></td>
                            <td>amit@ecocharge.com</td>
                            <td>9876543213</td>
                            <td><span class="badge agent">Agent</span></td>
                            <td><span class="badge active">Active</span></td>
                            <td>Jan 12, 2026</td>
                            <td>
                                <button class="icon-btn" onclick="editUser('U004')"><i class="fas fa-edit"></i></button>
                                <button class="icon-btn" onclick="suspendUser('U004')"><i class="fas fa-ban"></i></button>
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
        function searchUsers() {
            const searchTerm = document.getElementById('searchUser').value;
            alert(`Searching for: ${searchTerm}`);
        }
        
        function addUser() {
            alert('Open add user modal/form');
        }
        
        function editUser(userId) {
            alert(`Edit user: ${userId}`);
        }
        
        function suspendUser(userId) {
            if (confirm(`Suspend user ${userId}?`)) {
                alert(`User ${userId} has been suspended`);
            }
        }
    </script>
</body>
</html>