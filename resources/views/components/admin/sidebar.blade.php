<ul class="navbar-nav bg-gradient-danger sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon rotate-n-15">
            <img src="{{ asset('img/logo.png') }}" height="50px" />
        </div>
        <div class="sidebar-brand-text mx-3">SpicyCrunch</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.index') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <div class="sidebar-heading pt-5">
        Kelola
    </div>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-cog"></i>
            <span>Toko</span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-none collapse-inner rounded">
                <a class="collapse-item text-white" href="{{ route('product.index') }}">Produk</a>
                <a class="collapse-item text-white" href="{{ route('transaction.index') }}">Pesanan</a>
            </div>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
            aria-expanded="true" aria-controls="collapseUtilities">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Manajemen</span>
        </a>
        <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
            <div class="bg-none collapse-inner rounded">
                <a class="collapse-item text-white" href="{{ route('user.index') }}">Pengguna</a>
            </div>
        </div>
    </li>

    <li class="nav-item">
        <a id="nav-menu-logout" href="#">
            <form id="logout-form-navbar" action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit"
                    style="background: none; border: none; width: 100%; text-align: left; padding: 12px 16px; cursor: pointer; color: #f8d9d6; font-size: 13.5px;">
                    <i class="fas fa-right-from-bracket" style="margin-left: 0.3rem; margin-right: 0.3rem;"></i> Logout
                </button>
            </form>
        </a>
    </li>

    <script>
        document.getElementById('logout-form-navbar').addEventListener('submit', function() {
            localStorage.removeItem('auth_token');
            localStorage.removeItem('auth_user');
        });
    </script>

    <hr class="sidebar-divider d-none d-md-block">
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
