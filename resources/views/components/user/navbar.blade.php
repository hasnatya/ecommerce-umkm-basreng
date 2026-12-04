<section id="header">
    <a href="#"><img src="{{ asset('img/logo.png') }}" class="logo" alt="" height="25px"></a>

    <div>
        <ul id="navbar">
            <li><a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">home</a></li>
            <li><a class="{{ request()->routeIs('shop') ? 'active' : '' }}" href="{{ route('shop') }}">shop</a></li>
            <li><a class="{{ request()->routeIs('blog') ? 'active' : '' }}" href="{{ route('blog') }}">blog</a></li>
            <li><a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">about</a></li>
            <li><a class="{{ request()->routeIs('contact') ? 'active' : '' }}"
                    href="{{ route('contact') }}">contact</a></li>
            <li id="nav-account" class="nav-account">
                <a href="#" class="account-toggle" id="nav-account-toggle">
                    <i class="fas fa-user-circle"></i>
                    <span id="nav-account-label">Account</span>
                    <i class="fas fa-caret-down"></i>
                </a>
                <div id="nav-account-menu" class="account-menu">
                    <a href="{{ route('login') }}" id="nav-menu-login"><i class="fas fa-right-to-bracket"></i>
                        Login</a>
                    <a href="{{ route('register') }}" id="nav-menu-register">Register</a>
                    <a href="/orders" id="nav-menu-orders" class="hidden">
                        <i class="fas fa-box"></i>My Orders</a>
                    <a href="{{ route('admin.index') }}" id="nav-menu-admin">Dashboard Admin</a>
                    <a href="#" id="nav-menu-logout" class="hidden">
                        <form id="logout-form-navbar" action="{{ route('logout') }}" method="POST"
                            style="display: inline;">
                            @csrf
                            <button type="submit"
                                style="background: none; border: none; width: 100%; text-align: left; padding: 12px 16px; cursor: pointer; color: #f8d9d6; font-size: 13.5px;">
                                <i class="fas fa-right-from-bracket"
                                    style="margin-left: 0.3rem; margin-right: 0.3rem;"></i> Logout
                            </button>
                        </form>
                    </a>
                </div>
            </li>
            <li id="lg-bag"><a href="{{ route('cart') }}"><i class="fas fa-shopping-cart"></i></a></li>
            <a href="#" id="close"><i class="fa-solid fa-xmark"></i></a>
        </ul>
    </div>
    <div id="mobile">
        <a href="{{ route('cart') }}"><i class="fas fa-shopping-cart"></i></a>
        <i id="bar" class="fas fa-outdent"></i>
    </div>
</section>
