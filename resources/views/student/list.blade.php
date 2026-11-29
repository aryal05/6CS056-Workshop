<x-layouts.app title="Students">
    <div class="page-header">
        <div>
            <h1>Students</h1>
            <p>Manage the students registered with the training institute.</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn">Create Student</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('students.show', $student) }}" class="link">View</a>
                                <a href="{{ route('students.edit', $student) }}" class="link">Edit</a>
                                <x-delete-form :action="route('students.destroy', $student)" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
