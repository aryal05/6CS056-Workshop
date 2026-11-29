<x-layouts.app title="Home">
    <section class="welcome">
        <h1>Training Institute Management System</h1>
        <p>Staff can manage shared student records and their own courses from one secure application.</p>

        <div class="actions" style="justify-content: center">
            @auth
                <a href="{{ route('students.index') }}" class="btn">Manage Students</a>
                <a href="{{ route('courses.index') }}" class="btn">Manage Courses</a>
            @else
                <a href="{{ route('register') }}" class="btn">Register</a>
                <a href="{{ route('login') }}" class="btn">Log In</a>
            @endauth
        </div>
    </section>
</x-layouts.app>
