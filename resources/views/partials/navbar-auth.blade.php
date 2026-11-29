<header class="navbar">
    <div class="container">
        <a href="{{ route('dashboard') }}" class="navbar-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Depmipatek" class="navbar-logo">
            <span class="navbar-title">DEPMIPATEK</span>
        </a>

        <div class="navbar-profile">
            <span class="navbar-avatar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <circle cx="12" cy="10" r="3"></circle>
                    <path d="M6.2 18.4a7 7 0 0 1 11.6 0"></path>
                </svg>
            </span>
            <span class="navbar-name">{{ auth()->user()->username }}</span>

            @if(auth()->user()->isStaff())
            <a href="{{ route('admin.users.index') }}" class="navbar-btn" aria-label="Panel Admin">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg>
                <span class="navbar-btn-label">Admin</span>
            </a>
            @endif

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="navbar-btn">Sign Out</button>
            </form>
        </div>
    </div>
</header>
