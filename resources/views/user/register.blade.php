<x-user.layout title="Register - SpicyCrunch">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    @endpush

    <div class="auth-page">
        <div class="auth-header">
            <h2>Create New Account! 🔥</h2>
            <p>Sign up now and enjoy the addictive spicy sensation!</p>
        </div>

        <div class="auth-container">
            <div class="auth-wrapper">
                <form id="register-form" class="auth-form-box">
                    <h2>Register</h2>
                    <span class="form-subtitle">Fill in the following details to create an account on SpicyCrunch.</span>

                    <div class="auth-input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" name="username" id="register-username" placeholder="Username" required>
                    </div>
                    
                    <div class="auth-input-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" id="register-email" placeholder="Email" required>
                    </div>
                    
                    <div class="auth-input-group">
                        <i class="fas fa-user-circle"></i>
                        <input type="text" name="nama_lengkap" id="register-nama_lengkap" placeholder="Full Name" required>
                    </div>
                    
                    <div class="auth-input-group">
                        <i class="fas fa-phone"></i>
                        <input type="tel" name="nomor_telepon" id="register-nomor_telepon" placeholder="Phone Number (Optional)">
                    </div>
                    
                    <div class="auth-input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="register-password" placeholder="Password" required>
                        <span class="auth-toggle-password" onclick="togglePassword('register-password')">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    
                    <div class="auth-input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password_confirmation" id="register-password_confirmation" placeholder="Confirm Password" required>
                        <span class="auth-toggle-password" onclick="togglePassword('register-password_confirmation')">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    
                    <button type="submit" class="auth-btn">
                        <i class="fas fa-user-plus"></i>
                        <span>Register Now</span>
                    </button>
                    
                    <p class="auth-link">Already have an account? <a href="{{ route('login') }}">Login now</a></p>
                    
                    <div id="register-message" class="auth-message"></div>
                </form>

                <div class="auth-info">
                    <div class="auth-info-image">
                        <img src="{{ asset('img/gambar1 (1).jpg') }}" alt="Spicy Basreng" onerror="this.src='https://via.placeholder.com/200x200?text=Spicy+Basreng'">
                    </div>
                    <h2>Welcome to the Spicy Fans!</h2>
                    <p>Join thousands of spicy lovers and enjoy:</p>
                    <ul class="auth-list">
                        <li>Faster checkout without re-entering data</li>
                        <li>Exclusive promo notifications via email</li>
                        <li>Real-time order status tracking</li>
                        <li>Complete purchase history</li>
                        <li>Special vouchers for new members!</li>
                    </ul>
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