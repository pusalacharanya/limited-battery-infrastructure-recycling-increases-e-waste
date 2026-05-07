// Handle Login
if (document.getElementById('loginForm')) {
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        
        // Demo users
        const users = {
            'user@example.com': { role: 'user', name: 'John Doe' },
            'admin@ecocharge.com': { role: 'admin', name: 'Admin User' },
            'partner@recycle.com': { role: 'partner', name: 'Recycling Corp' },
            'agent@collect.com': { role: 'agent', name: 'Agent Smith' }
        };
        
        if (users[email] && password) {
            localStorage.setItem('currentUser', JSON.stringify(users[email]));
            
            // Redirect based on role
            if (users[email].role === 'user') {
                window.location.href = '../user/dashboard.html';
            } else if (users[email].role === 'admin') {
                window.location.href = '../admin/dashboard.html';
            } else if (users[email].role === 'partner') {
                window.location.href = '../partner/dashboard.html';
            } else if (users[email].role === 'agent') {
                window.location.href = '../agent/dashboard.html';
            }
        } else {
            alert('Invalid credentials! Try: user@example.com / any password');
        }
    });
}

// Handle Registration
if (document.getElementById('registerForm')) {
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const password = document.getElementById('password').value;
        const confirm = document.getElementById('confirm_password').value;
        
        if (password !== confirm) {
            alert('Passwords do not match!');
            return;
        }
        
        const role = document.getElementById('role').value;
        const userData = {
            name: document.getElementById('fullname').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            role: role
        };
        
        localStorage.setItem('currentUser', JSON.stringify(userData));
        alert('Registration successful! Please login.');
        window.location.href = 'login.html';
    });
}