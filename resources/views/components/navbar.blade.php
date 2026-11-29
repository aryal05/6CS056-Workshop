<nav class="navbar">
    <a href="{{ route('home') }}" class="brand">Training Institute</a>

    <div class="navbar-links">
        @auth
            <span class="user-label">{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
            <a
                href="{{ route('courses.index') }}"
                class="{{ request()->routeIs('courses.*') ? 'active' : '' }}"
            >Courses</a>
            <a
                href="{{ route('students.index') }}"
                class="{{ request()->routeIs('students.*') ? 'active' : '' }}"
            >Students</a>
            <form action="{{ route('logout') }}" method="POST" class="inline-form">
                @csrf
                <button type="submit" class="nav-button">Log Out</button>
            </form>
        @else
            <a
                href="{{ route('register') }}"
                class="{{ request()->routeIs('register*') ? 'active' : '' }}"
            >Register</a>
            <a
                href="{{ route('login') }}"
                class="{{ request()->routeIs('login*') ? 'active' : '' }}"
            >Login</a>
        @endauth
    </div>
</nav>
