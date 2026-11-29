<x-layouts.app title="Course Details">
    <h1>Course Details</h1>

    <dl class="details">
        <dt>ID</dt>
        <dd>{{ $course->id }}</dd>
        <dt>Name</dt>
        <dd>{{ $course->name }}</dd>
        <dt>Owner</dt>
        <dd>{{ $course->user->name }}</dd>
        <dt>Description</dt>
        <dd>{{ $course->description ?: 'Not provided' }}</dd>
        <dt>Duration</dt>
        <dd>{{ $course->duration }} weeks</dd>
        <dt>Fee (NPR)</dt>
        <dd>{{ $course->currency }} {{ number_format((float) $course->fee, 2) }}</dd>
        <dt>Difficulty</dt>
        <dd>{{ $course->difficulty }}</dd>
        <dt>Active</dt>
        <dd>{{ $course->is_active ? 'Yes' : 'No' }}</dd>
    </dl>

    <div class="actions">
        <a href="{{ route('courses.edit', $course) }}" class="btn">Edit Course</a>
        <a href="{{ route('courses.index') }}" class="link">Back to Courses</a>
    </div>
</x-layouts.app>
