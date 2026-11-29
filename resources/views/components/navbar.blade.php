<nav class="navbar">
    <a href="{{ route('home') }}" class="brand">Training Institute</a>

    <div class="navbar-links">
        <a
            href="{{ route('students.index') }}"
            class="{{ request()->routeIs('students.*') ? 'active' : '' }}"
        >Students</a>
        <a
            href="{{ route('courses.index') }}"
            class="{{ request()->routeIs('courses.*') ? 'active' : '' }}"
        >Courses</a>
    </div>
</nav>
