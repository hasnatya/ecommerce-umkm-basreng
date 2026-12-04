// public/js/auth.js

// Login Handler
const loginForm = document.getElementById('login-form');
if (loginForm) {
    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const username = document.getElementById('login-username').value;
        const password = document.getElementById('login-password').value;
        const messageEl = document.getElementById('login-message');

        // Reset message
        messageEl.innerHTML = '';
        messageEl.className = '';

        // Disable button
        const submitBtn = loginForm.querySelector('button');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
        submitBtn.disabled = true;

        try {
            const response = await axios.post('/api/auth/login', {
                username: username,
                password: password
            });

            if (response.data?.data?.token) {
                localStorage.setItem('auth_token', response.data.data.token);
                localStorage.setItem('auth_user', JSON.stringify(response.data.data.user));
                axios.defaults.headers.common['Authorization'] = `Bearer ${response.data.data.token}`;

                messageEl.innerHTML = '<i class="fas fa-check-circle"></i> Login successful! Redirecting...';
                messageEl.className = 'success';

                // Let Laravel handle the redirect via session
                loginForm.submit();
            }
        } catch (error) {
            let message = 'Username or password is incorrect';
            if (error.response?.data?.message) {
                message = error.response.data.message;
            }
            messageEl.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
            messageEl.className = 'error';

            // Reset button
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    });
}

// Register Handler
const registerForm = document.getElementById('register-form');
if (registerForm) {
    registerForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = {
            username: document.getElementById('register-username').value,
            email: document.getElementById('register-email').value,
            nama_lengkap: document.getElementById('register-nama_lengkap').value,
            nomor_telepon: document.getElementById('register-nomor_telepon').value,
            password: document.getElementById('register-password').value,
            password_confirmation: document.getElementById('register-password_confirmation').value
        };

        const messageEl = document.getElementById('register-message');
        messageEl.innerHTML = '';
        messageEl.className = '';

        // Validasi password match
        if (formData.password !== formData.password_confirmation) {
            messageEl.innerHTML = '<i class="fas fa-exclamation-circle"></i> Passwords do not match!';
            messageEl.className = 'error';
            return;
        }

        // Validasi password length
        if (formData.password.length < 8) {
            messageEl.innerHTML = '<i class="fas fa-exclamation-circle"></i> Password must be at least 8 characters long!';
            messageEl.className = 'error';
            return;
        }

        // Disable button
        const submitBtn = registerForm.querySelector('button');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
        submitBtn.disabled = true;

        try {
            const response = await axios.post('/api/auth/register', formData);
            if (response.data?.data?.token) {
                messageEl.innerHTML = '<i class="fas fa-check-circle"></i> Registration successful! Please login.';
                messageEl.className = 'success';

                // Reset form
                document.getElementById('register-form').reset();

                // Redirect ke halaman login setelah 2 detik
                setTimeout(() => {
                    window.location.href = '/login';
                }, 2000);
            }
        } catch (error) {
            let message = 'Registration failed. Please try again.';
            if (error.response?.data?.message) {
                message = error.response.data.message;
            }
            if (error.response?.data?.errors) {
                const errors = error.response.data.errors;
                message = Object.values(errors).flat().join(', ');
            }
            messageEl.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
            messageEl.className = 'error';

            // Reset button
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    });
}

// Cek auth status untuk redirect
function checkAuthForPages() {
    const token = localStorage.getItem('auth_token');
    const currentPage = window.location.pathname;

    // Jika sudah login dan mencoba akses login/register, redirect ke home
    if (token && (currentPage === '/login' || currentPage === '/register')) {
        window.location.href = '/';
    }
}

// Set default header jika token ada
const token = localStorage.getItem('auth_token');
if (token) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
}

axios.defaults.headers.common['Accept'] = 'application/json';
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

function getAuthUser() {
    const userJson = localStorage.getItem('auth_user');
    return userJson ? JSON.parse(userJson) : null;
}

function clearAuth() {
    localStorage.removeItem('auth_token');
    localStorage.removeItem('auth_user');
    delete axios.defaults.headers.common['Authorization'];
}

function updateAccountMenu() {
    const authUser = getAuthUser();
    const loginMenu = document.getElementById('nav-menu-login');
    const registerMenu = document.getElementById('nav-menu-register');
    const logoutMenu = document.getElementById('nav-menu-logout');
    const adminMenu = document.getElementById('nav-menu-admin');
    const ordersMenu = document.getElementById('nav-menu-orders');
    const accountLabel = document.getElementById('nav-account-label');

    if (!loginMenu || !registerMenu || !logoutMenu || !accountLabel) {
        return;
    }

    if (authUser) {
        loginMenu.classList.add('hidden');
        registerMenu.classList.add('hidden');
        ordersMenu?.classList.remove('hidden');
        logoutMenu.classList.remove('hidden');
        adminMenu?.classList.add('hidden');
        accountLabel.textContent = authUser.nama_lengkap || authUser.username || 'Account';

        if (authUser.role == "admin") {
            ordersMenu?.classList.add('hidden');
            adminMenu?.classList.remove('hidden');
        }
    } else {
        loginMenu.classList.remove('hidden');
        registerMenu.classList.remove('hidden');
        ordersMenu?.classList.add('hidden');
        logoutMenu.classList.add('hidden');
        adminMenu?.classList.add('hidden');
        accountLabel.textContent = 'Account';
    }
}

function showLogoutOverlay(show = true) {
    const overlay = document.getElementById('logout-overlay');
    if (!overlay) {
        return;
    }

    overlay.classList.toggle('active', show);
}

const accountMenu = document.getElementById('nav-account');
const accountToggle = document.getElementById('nav-account-toggle');
const logoutMenu = document.getElementById('nav-menu-logout');

if (accountToggle && accountMenu) {
    accountToggle.addEventListener('click', (event) => {
        event.preventDefault();
        accountMenu.classList.toggle('active');
    });
}

if (logoutMenu) {
    logoutMenu.addEventListener('click', async (event) => {
        event.preventDefault();
        showLogoutOverlay(true);

        try {
            const token = localStorage.getItem('auth_token');
            if (token) {
                axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
                await axios.post('/api/auth/logout');
            }
        } catch (error) {
            // ignore error and continue logout locally
        }

        clearAuth();
        updateAccountMenu();
        accountMenu?.classList.remove('active');
        setTimeout(() => {
            showLogoutOverlay(false);
            window.location.href = '/';
        }, 700);
    });
}

document.addEventListener('click', (event) => {
    if (!accountMenu || !accountToggle) {
        return;
    }

    const isClickInside = accountMenu.contains(event.target) || accountToggle.contains(event.target);
    if (!isClickInside) {
        accountMenu.classList.remove('active');
    }
});

updateAccountMenu();

// Jalankan cek auth
checkAuthForPages();