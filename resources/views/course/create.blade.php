<x-layouts.app title="Create Course">
    <h1>Create Course</h1>

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        @include('course._form')

        <div class="actions">
            <button type="submit" class="btn">Create Course</button>
            <a href="{{ route('courses.index') }}" class="link">Cancel</a>
        </div>
    </form>
</x-layouts.app>
