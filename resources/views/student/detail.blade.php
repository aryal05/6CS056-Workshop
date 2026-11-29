<x-layouts.app title="Student Details">
    <h1>Student Details</h1>

    <dl class="details">
        <dt>ID</dt>
        <dd>{{ $student->id }}</dd>
        <dt>Name</dt>
        <dd>{{ $student->name }}</dd>
        <dt>Email</dt>
        <dd>{{ $student->email }}</dd>
        <dt>Phone</dt>
        <dd>{{ $student->phone }}</dd>
        <dt>Address</dt>
        <dd>{{ $student->address ?: 'Not provided' }}</dd>
        <dt>Date of Birth</dt>
        <dd>{{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}</dd>
        <dt>Age</dt>
        <dd>{{ $student->age ?? 'Not available' }}</dd>
    </dl>

    <div class="actions">
        <a href="{{ route('students.edit', $student) }}" class="btn">Edit Student</a>
        <a href="{{ route('students.index') }}" class="link">Back to Students</a>
    </div>
</x-layouts.app>
