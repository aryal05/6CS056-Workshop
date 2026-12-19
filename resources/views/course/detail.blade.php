
<x-layouts.app title="Course Details">

    <div class="w-full max-w-3xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Course Details</h1>
            <p class="mt-1 text-sm text-gray-600">View detailed information for this training course.</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500">ID</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $course->id }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                    <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->name }}</dd>
                </div>

                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $course->description }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Duration</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $course->duration }} weeks</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Fee</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $course->fee }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $course->difficulty }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Active</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
                </div>
            </dl>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 mt-6 pt-6 border-t border-gray-200">
                <a href="{{ route('courses.edit', $course) }}"
                   class="inline-flex justify-center items-center px-4 py-2 rounded-md text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                    Edit Course
                </a>

                <a href="{{ route('courses.index') }}"
                   class="inline-flex justify-center items-center px-4 py-2 rounded-md text-sm font-medium bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                    Back to Courses
                </a>
            </div>
        </div>
    </div>

</x-layouts.app>
