<x-layouts.app title="Courses">
    <div class="page-header">
        <div>
            <h1>Courses</h1>
            <p>Manage the courses offered by the training institute.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="btn">Create Course</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Owner</th>
                    <th>Duration</th>
                    <th>Fee (NPR)</th>
                    <th>Difficulty</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->user->name }}</td>
                        <td>{{ $course->duration }} weeks</td>
                        <td>{{ $course->currency }} {{ number_format((float) $course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('courses.show', $course) }}" class="link">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="link">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
