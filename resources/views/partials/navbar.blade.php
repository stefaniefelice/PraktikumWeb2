<header class="pink-navbar">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between py-3" style="gap: 0.75rem;">
            <a href="{{ route('home') }}" class="pink-brand">
                <span class="pink-brand-dot"></span>
                <span>Stefanie Felice</span>
            </a>

            <nav class="d-flex flex-wrap align-items-center" style="gap: 0.25rem;">
                <a href="{{ route('home') }}" class="pink-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="pink-nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                <a href="{{ route('education') }}" class="pink-nav-link {{ request()->routeIs('education') ? 'active' : '' }}">Education</a>
                <a href="{{ route('beranda') }}" class="pink-nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}">Unggulan</a>
                <a href="{{ route('portfolio.index') }}" class="pink-nav-link {{ request()->routeIs('portfolio.*') ? 'active' : '' }}">Portfolio</a>
                <a href="{{ route('contact') }}" class="pink-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
            </nav>

            <div class="d-flex flex-wrap align-items-center" style="gap: 0.5rem;">
                @auth
                    <a href="{{ route('profile.saya') }}" class="pink-user-chip">
                        {{ Auth::user()->name }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-pink-outline">Logout</button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="btn btn-sm btn-pink">Login</a>
                @endguest
            </div>
        </div>
    </div>

    @auth
        @if (Auth::user()->role === 'admin')
            <div class="pink-admin-strip">
                <div class="container d-flex flex-wrap align-items-center" style="gap: 0.45rem;">
                    <span class="small font-weight-bold mr-1" style="color: var(--berry-700);">Kelola:</span>
                    <a href="{{ route('admin.dashboard') }}" class="pink-admin-pill {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('projects.index') }}" class="pink-admin-pill {{ request()->routeIs('projects.*') ? 'active' : '' }}">Projects</a>
                    <a href="{{ route('contacts.index') }}" class="pink-admin-pill {{ request()->routeIs('contacts.*') ? 'active' : '' }}">Messages</a>
                    <a href="{{ route('categories.index') }}" class="pink-admin-pill {{ request()->routeIs('categories.*') ? 'active' : '' }}">Categories</a>
                    <a href="{{ route('skills.index') }}" class="pink-admin-pill {{ request()->routeIs('skills.*') ? 'active' : '' }}">Skills</a>
                    <a href="{{ route('experiences.index') }}" class="pink-admin-pill {{ request()->routeIs('experiences.*') ? 'active' : '' }}">Experiences</a>
                    <a href="{{ route('educations.index') }}" class="pink-admin-pill {{ request()->routeIs('educations.*') ? 'active' : '' }}">Educations</a>
                </div>
            </div>
        @endif
    @endauth
</header>
