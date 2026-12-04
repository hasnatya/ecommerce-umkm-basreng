<x-user.layout title="Login - SpicyCrunch">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    @endpush

    <div class="auth-page" style="background: linear-gradient(rgb(17, 17, 17) 0%, rgb(36, 16, 14) 35%, rgb(71, 28, 21) 70%)">
        <div class="auth-header">
            <h2>Welcome Back! 🌶️</h2>
            <p>Make your taste buds dance with our spicy snacks!</p>
        </div>

        <div class="auth-container">
            <div class="auth-wrapper" style="align-items: center;">
                <form id="login-form" method="POST" action="{{ route('logingIn') }}">
                    @csrf
                    <h2>Login</h2>
                    <span class="form-subtitle">Please log in with your username and password.</span>

                    <div class="auth-input-group" style="margin-top: 2rem;">
                        <i class="fas fa-user"></i>
                        <input type="text" name="username" id="login-username" placeholder="Username" required>
                    </div>

                    <div class="auth-input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="login-password" placeholder="Password" required>
                        <span class="auth-toggle-password" onclick="togglePassword('login-password')">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>

                    <button type="submit" class="auth-btn">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Login Now</span>
                    </button>

                    <p class="auth-link">Don't have an account? <a href="{{ route('register') }}">Register now</a></p>

                    <div id="login-message" class="auth-message"></div>
                </form>

                <div class="auth-info">
                    <div class="auth-info-image">
                        <img src="{{ asset('img/gambar5.jpg') }}" alt="Spicy Snack"
                            onerror="this.src='https://via.placeholder.com/200x200?text=Spicy+Snack'">
                    </div>
                    <h2>Login to Your Account</h2>
                    <p>Register for a faster checkout experience, get promo notifications, and track your order status.</p>
                    <div class="auth-benefits">
                        <div class="auth-benefit-item">
                            <i class="fas fa-shipping-fast"></i>
                            <span>Fast Shipping to All Regions in Indonesia</span>
                        </div>
                        <div class="auth-benefit-item">
                            <i class="fas fa-tags"></i>
                            <span>Exclusive Promos & Discounts for Members</span>
                        </div>
                        <div class="auth-benefit-item">
                            <i class="fas fa-clock"></i>
                            <span>Track Order Status in Real-time</span>
                        </div>
                        <div class="auth-benefit-item">
                            <i class="fas fa-fire"></i>
                            <span>Spicy Experiences You can't get enough of!</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function togglePassword(fieldId) {
                const field = document.getElementById(fieldId);
                const icon = event.currentTarget.querySelector('i');
                if (field.type === 'password') {
                    field.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    field.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            }
        </script>
    @endpush
</x-user.layout>
