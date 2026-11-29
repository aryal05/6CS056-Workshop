<x-layouts.app title="Home">
    <section class="welcome">
        <h1>Training Institute Management System</h1>
        <p>Manage student records and the institute's course catalogue from one application.</p>

        <div class="actions" style="justify-content: center">
            <a href="{{ route('students.index') }}" class="btn">Manage Students</a>
            <a href="{{ route('courses.index') }}" class="btn">Manage Courses</a>
        </div>
    </section>
</x-layouts.app>
