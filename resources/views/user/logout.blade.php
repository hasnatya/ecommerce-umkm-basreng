<x-user.layout title="Logout - SpicyCrunch">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    @endpush

    <div class="auth-page">
        <div class="auth-header">
            <h2>Sampai Jumpa! 🌶️</h2>
            <p>Terima kasih telah berbelanja di SpicyCrunch.</p>
        </div>

        <div class="auth-container">
            <div class="auth-logout-card">
                <div class="logout-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <h2>Logging out...</h2>
                <div class="auth-spinner"></div>
                <p id="logout-message">Tunggu sebentar, kami sedang memproses logout Anda.</p>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
        <script>
            function clearAuth() {
                localStorage.removeItem('auth_token');
                localStorage.removeItem('auth_user');
                delete axios.defaults.headers.common['Authorization'];
            }

            async function doLogout() {
                const token = localStorage.getItem('auth_token');
                if (token) {
                    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
                    try {
                        await axios.post('/api/auth/logout');
                    } catch (error) {
                        console.error('Logout API error:', error);
                    }
                }

                clearAuth();
                
                const messageEl = document.getElementById('logout-message');
                messageEl.innerHTML = '<i class="fas fa-check-circle"></i> Logout berhasil! Sampai jumpa lagi... 🌶️';
                
                setTimeout(() => {
                    window.location.href = '/';
                }, 1000);
            }

            doLogout();
        </script>
    @endpush
</x-user.layout>