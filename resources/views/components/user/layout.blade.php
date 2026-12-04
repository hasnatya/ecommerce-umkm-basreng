<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SpicyCrunch - Snack Pedas Renyah' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    @stack('styles')
</head>

<body>
    {{-- Sync token session → localStorage hanya saat web login --}}
    @if(session('api_token') && Auth::check())
    <script>
        (function() {
            const sessionToken = '{{ session('api_token') }}';
            if (localStorage.getItem('auth_token') !== sessionToken) {
                localStorage.setItem('auth_token', sessionToken);
                localStorage.setItem('auth_user', JSON.stringify({!! json_encode(
                    Auth::user()->only(['id', 'username', 'email', 'nama_lengkap', 'nomor_telepon', 'role'])
                ) !!}));
            }
        })();
    </script>
    @endif

    <x-user.navbar></x-user.navbar>
    <div id="logout-overlay" class="logout-overlay">
        <div class="logout-card">
            <i class="fas fa-spinner fa-spin"></i>
            <span>Logging out...</span>
        </div>
    </div>
    <main>
        {{ $slot }}
    </main>
    <x-user.footer></x-user.footer>
    
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="{{ asset('js/auth.js') }}"></script>
    @stack('scripts')
</body>

</html>