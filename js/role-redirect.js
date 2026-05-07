// Role-based sidebar and redirect logic
document.addEventListener('DOMContentLoaded', function() {
    const user = JSON.parse(localStorage.getItem('currentUser'));
    
    if (!user && !window.location.pathname.includes('login') && 
        !window.location.pathname.includes('register')) {
        window.location.href = '../auth/login.html';
        return;
    }
    
    // Load appropriate sidebar based on role
    const sidebar = document.getElementById('sidebar') || document.getElementById('admin-sidebar');
    if (sidebar) {
        let menuItems = [];
        
        if (user.role === 'user') {
            menuItems = [
                { icon: 'fas fa-tachometer-alt', text: 'Dashboard', link: 'dashboard.html' },
                { icon: 'fas fa-user', text: 'Profile', link: 'profile.html' },
                { icon: 'fas fa-map-marker-alt', text: 'Find Centers', link: 'find-centers.html' },
                { icon: 'fas fa-calendar-plus', text: 'Schedule Pickup', link: 'schedule-pickup.html' },
                { icon: 'fas fa-list', text: 'My Requests', link: 'my-requests.html' },
                { icon: 'fas fa-gift', text: 'Rewards', link: 'rewards.html' }
            ];
        } else if (user.role === 'admin') {
            menuItems = [
                { icon: 'fas fa-tachometer-alt', text: 'Dashboard', link: 'dashboard.html' },
                { icon: 'fas fa-users', text: 'Manage Users', link: 'manage-users.html' },
                { icon: 'fas fa-building', text: 'Manage Centers', link: 'manage-centers.html' },
                { icon: 'fas fa-tasks', text: 'Manage Requests', link: 'manage-requests.html' },
                { icon: 'fas fa-chart-bar', text: 'Reports', link: 'reports.html' }
            ];
        }
        
        sidebar.innerHTML = menuItems.map(item => `
            <a href="${item.link}" class="sidebar-item">
                <i class="${item.icon}"></i>
                <span>${item.text}</span>
            </a>
        `).join('');
        
        // Add logout option
        sidebar.innerHTML += `
            <a href="#" onclick="logout()" class="sidebar-item">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        `;
    }
});

function logout() {
    localStorage.removeItem('currentUser');
    window.location.href = '../index.html';
}