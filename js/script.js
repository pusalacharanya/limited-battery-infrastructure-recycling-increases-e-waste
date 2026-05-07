// Load header and footer components
function loadComponents() {
    fetch('../components/header.html')
        .then(response => response.text())
        .then(data => {
            document.getElementById('header-placeholder').innerHTML = data;
        });
    
    fetch('../components/footer.html')
        .then(response => response.text())
        .then(data => {
            document.getElementById('footer-placeholder').innerHTML = data;
        });
}

// Check authentication status
function checkAuth() {
    const user = localStorage.getItem('currentUser');
    if (!user && !window.location.pathname.includes('login') && 
        !window.location.pathname.includes('register')) {
        window.location.href = '../auth/login.html';
    }
    return user ? JSON.parse(user) : null;
}

// Logout function
function logout() {
    localStorage.removeItem('currentUser');
    window.location.href = '../index.html';
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    // Load components if placeholders exist
    if (document.getElementById('header-placeholder')) {
        loadComponents();
    }
});