<x-layouts.app title="Create Student">
    <h1>Create Student</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        @include('student._form', ['student' => new \App\Models\Student])

        <div class="actions">
            <button type="submit" class="btn">Create Student</button>
            <a href="{{ route('students.index') }}" class="link">Cancel</a>
        </div>
    </form>
</x-layouts.app>
