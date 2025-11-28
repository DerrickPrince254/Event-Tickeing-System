// Tickify Main JavaScript File
// Handles authentication, event management, and user interactions

class TickifyApp {
    constructor() {
        this.apiBase = '';
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.checkAuthStatus();
        this.initializeAnimations();
    }

    setupEventListeners() {
        // Login form
        const loginForm = document.getElementById('login-form');
        if (loginForm) {
            loginForm.addEventListener('submit', (e) => this.handleLogin(e));
        }

        // Registration form
        const registrationForm = document.getElementById('registration-form');
        if (registrationForm) {
            registrationForm.addEventListener('submit', (e) => this.handleRegistration(e));
        }

        // Password toggle
        this.setupPasswordToggle();

        // Navigation
        this.setupNavigation();
    }

    setupPasswordToggle() {
        // Login page password toggle
        const passwordToggle = document.getElementById('password-toggle');
        const passwordInput = document.getElementById('password');

        if (passwordToggle && passwordInput) {
            passwordToggle.addEventListener('click', () => {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                const icon = passwordToggle.querySelector('svg');
                if (type === 'text') {
                    icon.innerHTML = `
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.974 9.974 0 011.528-3.043m2.253 2.253a9.978 9.978 0 011.528 3.043M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"/>
                    `;
                } else {
                    icon.innerHTML = `
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    `;
                }
            });
        }

        // Registration page password toggles
        const regPasswordToggle = document.getElementById('password-toggle');
        const regPasswordInput = document.getElementById('password');
        const confirmPasswordToggle = document.getElementById('confirm-password-toggle');
        const confirmPasswordInput = document.getElementById('confirm-password');

        if (regPasswordToggle && regPasswordInput) {
            regPasswordToggle.addEventListener('click', () => {
                const type = regPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                regPasswordInput.setAttribute('type', type);
            });
        }

        if (confirmPasswordToggle && confirmPasswordInput) {
            confirmPasswordToggle.addEventListener('click', () => {
                const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                confirmPasswordInput.setAttribute('type', type);
            });
        }
    }

    setupNavigation() {
        // Update navigation based on auth status
        const userInfo = this.getUserInfo();
        if (userInfo) {
            this.updateNavigationForLoggedInUser(userInfo);
        }
    }

    async handleLogin(e) {
        e.preventDefault();

        const formData = new FormData(e.target);
        const email = formData.get('email');
        const password = formData.get('password');

        if (!email || !password) {
            this.showMessage('Please fill in all fields', 'error');
            return;
        }

        try {
            this.showLoading('login-button', true);

            const response = await fetch('login.php', {
                method: 'POST',
                body: JSON.stringify({ email, password }),
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            const data = await response.json();

            if (data.status === 'success') {
                this.showMessage('Login successful! Redirecting...', 'success');

                // Store user info
                localStorage.setItem('userLoggedIn', 'true');
                localStorage.setItem('userInfo', JSON.stringify(data.user));

                // Redirect after short delay
                setTimeout(() => {
                    window.location.href = 'client.html';
                }, 1500);
            } else {
                this.showMessage(data.message || 'Login failed', 'error');
            }
        } catch (error) {
            console.error('Login error:', error);
            this.showMessage('An error occurred. Please try again.', 'error');
        } finally {
            this.showLoading('login-button', false);
        }
    }

    async handleRegistration(e) {
        e.preventDefault();

        const formData = new FormData(e.target);
        const name = formData.get('name');
        const email = formData.get('email');
        const tel = formData.get('tel');
        const password = formData.get('password');
        const confirmPassword = formData.get('confirm-password');

        // Validation
        if (!name || !email || !tel || !password) {
            this.showMessage('Please fill in all fields', 'error');
            return;
        }

        if (password !== confirmPassword) {
            this.showMessage('Passwords do not match', 'error');
            return;
        }

        if (!this.validateEmail(email)) {
            this.showMessage('Please enter a valid email address', 'error');
            return;
        }

        if (!this.validatePhone(tel)) {
            this.showMessage('Please enter a valid phone number (+254XXXXXXXXX)', 'error');
            return;
        }

        try {
            this.showLoading('register-button', true);

            const response = await fetch('register.php', {
                method: 'POST',
                body: JSON.stringify({ name, email, tel, password, confirm_password: confirmPassword }),
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            const data = await response.json();

            if (data.status === 'success') {
                this.showMessage('Registration successful! Welcome to Tickify!', 'success');

                // Store user info
                localStorage.setItem('userLoggedIn', 'true');
                localStorage.setItem('userInfo', JSON.stringify(data.user));

                // Redirect after short delay
                setTimeout(() => {
                    window.location.href = 'client.html';
                }, 2000);
            } else {
                this.showMessage(data.message || 'Registration failed', 'error');
            }
        } catch (error) {
            console.error('Registration error:', error);
            this.showMessage('An error occurred. Please try again.', 'error');
        } finally {
            this.showLoading('register-button', false);
        }
    }

    validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    validatePhone(phone) {
        const re = /^\+254\d{9}$/;
        return re.test(phone);
    }

    showMessage(message, type) {
        const messageBox = document.getElementById('status-message-box');
        if (!messageBox) return;

        messageBox.textContent = message;
        messageBox.className = `mb-4 p-4 rounded-xl text-center font-medium transition-all duration-300 ${type === 'success' ? 'bg-green-100 text-green-800 border border-green-200' :
                type === 'error' ? 'bg-red-100 text-red-800 border border-red-200' :
                    'bg-blue-100 text-blue-800 border border-blue-200'
            }`;
        messageBox.classList.remove('hidden');

        // Auto-hide after 5 seconds
        setTimeout(() => {
            messageBox.classList.add('hidden');
        }, 5000);
    }

    showLoading(buttonId, show) {
        const button = document.getElementById(buttonId);
        if (!button) return;

        const buttonText = button.querySelector('#button-text');
        const spinner = button.querySelector('#loading-spinner');

        if (show) {
            button.disabled = true;
            buttonText.textContent = 'Processing...';
            spinner.classList.remove('hidden');
        } else {
            button.disabled = false;
            buttonText.textContent = buttonId === 'login-button' ? 'Login' : 'Register';
            spinner.classList.add('hidden');
        }
    }

    checkAuthStatus() {
        const isLoggedIn = localStorage.getItem('userLoggedIn') === 'true';
        const userInfo = this.getUserInfo();

        if (isLoggedIn && userInfo) {
            this.updateNavigationForLoggedInUser(userInfo);
        }
    }

    getUserInfo() {
        try {
            return JSON.parse(localStorage.getItem('userInfo'));
        } catch {
            return null;
        }
    }

    updateNavigationForLoggedInUser(userInfo) {
        // Update profile section in navigation
        const profileElements = document.querySelectorAll('.user-profile-name');
        profileElements.forEach(el => {
            el.textContent = userInfo.name;
        });

        // Update auth buttons
        const authButtons = document.querySelectorAll('.auth-buttons');
        authButtons.forEach(container => {
            container.innerHTML = `
                <a href="client.html" class="text-gray-300 hover:text-indigo-400 transition duration-150">My Tickets</a>
                <button onclick="app.logout()" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition duration-150">
                    Logout
                </button>
            `;
        });
    }

    logout() {
        localStorage.removeItem('userLoggedIn');
        localStorage.removeItem('userInfo');
        window.location.href = 'homepage.html';
    }

    initializeAnimations() {
        // Add scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for animation
        const animatedElements = document.querySelectorAll('.feature-card, .event-card, .dashboard-card');
        animatedElements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });
    }

    // Event booking functionality
    async bookEvent(eventId) {
        const userInfo = this.getUserInfo();
        if (!userInfo) {
            if (confirm('Please login to book tickets. Would you like to go to the login page?')) {
                window.location.href = 'login.html';
            }
            return;
        }

        // Redirect to checkout page
        window.location.href = `checkout.html?eventId=${eventId}`;
    }
    // Search functionality
    searchEvents(query) {
        console.log('Searching for:', query);
        // In a real application, this would make an API call to search events
    }

    // Filter functionality
    filterEvents(category) {
        console.log('Filtering by category:', category);
        // In a real application, this would filter the events displayed
    }
}

// Initialize the app
let app;
document.addEventListener('DOMContentLoaded', () => {
    app = new TickifyApp();
});

// Global functions for onclick handlers
function bookTicket(eventId) {
    app.bookEvent(eventId);
}

function filterEvents() {
    const searchTerm = document.getElementById('search-events')?.value || '';
    const category = document.getElementById('category-filter')?.value || '';

    if (searchTerm) app.searchEvents(searchTerm);
    if (category) app.filterEvents(category);
}

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = TickifyApp;
}