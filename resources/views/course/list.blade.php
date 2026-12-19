
<x-layouts.app title="Courses">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Manage training courses, durations, fees, and availability.</p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-flex justify-center items-center px-4 py-2 rounded-md text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors whitespace-nowrap">
            Create Course
        </a>
    </div>

    <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="w-full sm:max-w-xs">
            <label for="course-search" class="sr-only">Search Courses</label>
            <input
                type="search"
                id="course-search"
                name="search"
                placeholder="Search by course name..."
                class="block w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600">Description</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Duration</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Fee</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Difficulty</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Active</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">{{ $course->id }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 whitespace-nowrap">{{ $course->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600 max-w-xs truncate">{{ $course->description }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">{{ $course->fee }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">{{ $course->is_active ? 'Yes' : 'No' }}</td>

                            <td class="px-4 py-3 text-sm whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="inline-flex items-center px-2.5 py-1.5 rounded-md text-xs font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors">
                                        View
                                    </a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="inline-flex items-center px-2.5 py-1.5 rounded-md text-xs font-medium text-blue-700 bg-blue-50 border border-blue-200 hover:bg-blue-100 transition-colors">
                                        Edit
                                    </a>

                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-sm text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let courseController = null;

        function createCourseActionLink(label, href, className) {
            const link = document.createElement('a');
            link.textContent = label;
            link.href = href;
            link.className = className;
            return link;
        }

        function buildTableRow(course) {
            const row = document.createElement('tr');
            row.className = 'hover:bg-gray-50 transition-colors';

            const columns = [
                { value: course.id, className: 'px-4 py-3 text-sm text-gray-600 whitespace-nowrap' },
                { value: course.name, className: 'px-4 py-3 text-sm font-medium text-gray-900 whitespace-nowrap' },
                { value: course.description ?? '', className: 'px-4 py-3 text-sm text-gray-600 max-w-xs truncate' },
                { value: course.duration + ' weeks', className: 'px-4 py-3 text-sm text-gray-700 whitespace-nowrap' },
                { value: course.fee, className: 'px-4 py-3 text-sm text-gray-700 whitespace-nowrap' },
                { value: course.difficulty, className: 'px-4 py-3 text-sm text-gray-700 whitespace-nowrap' },
                { value: course.is_active ? 'Yes' : 'No', className: 'px-4 py-3 text-sm text-gray-700 whitespace-nowrap' },
            ];

            columns.forEach(({ value, className }) => {
                const cell = document.createElement('td');
                cell.textContent = value;
                cell.className = className;
                row.appendChild(cell);
            });

            const actions = document.createElement('td');
            actions.className = 'px-4 py-3 text-sm whitespace-nowrap';

            const actionGroup = document.createElement('div');
            actionGroup.className = 'flex items-center gap-2';

            actionGroup.appendChild(createCourseActionLink(
                'View',
                `/courses/${encodeURIComponent(course.id)}`,
                'inline-flex items-center px-2.5 py-1.5 rounded-md text-xs font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors'
            ));
            actionGroup.appendChild(createCourseActionLink(
                'Edit',
                `/courses/${encodeURIComponent(course.id)}/edit`,
                'inline-flex items-center px-2.5 py-1.5 rounded-md text-xs font-medium text-blue-700 bg-blue-50 border border-blue-200 hover:bg-blue-100 transition-colors'
            ));

            const form = document.createElement('form');
            form.action = `/courses/${encodeURIComponent(course.id)}`;
            form.method = 'POST';
            form.className = 'inline';
            form.addEventListener('submit', (event) => {
                if (!confirm('Are you sure you want to delete this record?')) {
                    event.preventDefault();
                }
            });

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = document.querySelector('meta[name="csrf-token"]').content;

            const method = document.createElement('input');
            method.type = 'hidden';
            method.name = '_method';
            method.value = 'DELETE';

            const button = document.createElement('button');
            button.type = 'submit';
            button.className = 'inline-flex items-center px-2.5 py-1.5 rounded-md text-xs font-medium text-red-700 bg-red-50 border border-red-200 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-1 cursor-pointer transition-colors';
            button.textContent = 'Delete';

            form.append(csrf, method, button);
            actionGroup.appendChild(form);
            actions.appendChild(actionGroup);
            row.appendChild(actions);

            return row;
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();
            const params = new URLSearchParams();
            params.set('search', search);

            try {
                const response = await fetch(`{{ route('courses.search') }}?${params.toString()}`, {
                    signal: courseController.signal,
                    headers: {
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Search failed with status ${response.status}`);
                }

                let courses;
                try {
                    courses = await response.json();
                } catch (error) {
                    throw new Error('The server returned invalid JSON');
                }

                courseResults.replaceChildren();

                if (!Array.isArray(courses) || courses.length === 0) {
                    const row = document.createElement('tr');
                    const cell = document.createElement('td');
                    cell.colSpan = 8;
                    cell.className = 'px-4 py-8 text-center text-sm text-gray-500';
                    cell.textContent = 'No courses found.';
                    row.appendChild(cell);
                    courseResults.appendChild(row);
                    return;
                }

                courses.forEach((course) => {
                    courseResults.appendChild(buildTableRow(course));
                });
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.replaceChildren();
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 8;
                cell.className = 'px-4 py-8 text-center text-sm text-red-600';
                cell.textContent = 'Unable to search courses. Please try again.';
                row.appendChild(cell);
                courseResults.appendChild(row);
            }
        }

        searchInput.addEventListener('input', () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchCourses(searchInput.value);
            }, 300);
        });
    </script>

</x-layouts.app>
