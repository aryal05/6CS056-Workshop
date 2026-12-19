
<x-layouts.app title="Students">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-600">Browse, search, and manage registered student records.</p>
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-flex justify-center items-center px-4 py-2 rounded-md text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors whitespace-nowrap">
            Create Student
        </a>
    </div>

    <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="w-full sm:max-w-xs">
            <label for="student-search" class="sr-only">Search Students</label>
            <input
                type="search"
                id="student-search"
                name="search"
                placeholder="Search students..."
                class="block w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >
        </div>

        <div class="flex items-center gap-3">
            <button type="button"
                    id="student-previous"
                    disabled
                    class="px-3 py-1.5 rounded-md text-sm font-medium bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer transition-colors">
                Previous
            </button>
            <span id="student-page" class="text-sm font-medium text-gray-700 whitespace-nowrap">Page 1</span>
            <button type="button"
                    id="student-next"
                    disabled
                    class="px-3 py-1.5 rounded-md text-sm font-medium bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer transition-colors">
                Next
            </button>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Email</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        const studentTableBody = document.querySelector('#student-table-body');
        const studentSearch = document.querySelector('#student-search');
        const studentPrevious = document.querySelector('#student-previous');
        const studentNext = document.querySelector('#student-next');
        const studentPage = document.querySelector('#student-page');

        function createLink(label, href, className) {
            const link = document.createElement('a');
            link.textContent = label;
            link.href = href;
            link.className = className;
            return link;
        }

        function renderStudents(data) {
            studentTableBody.replaceChildren();

            if (!Array.isArray(data.students) || data.students.length === 0) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 5;
                cell.className = 'px-4 py-8 text-center text-sm text-gray-500';
                cell.textContent = 'No students found.';
                row.appendChild(cell);
                studentTableBody.appendChild(row);
                return;
            }

            data.students.forEach((student) => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50 transition-colors';

                const columns = [
                    { value: student.id, className: 'px-4 py-3 text-sm text-gray-600 whitespace-nowrap' },
                    { value: student.name, className: 'px-4 py-3 text-sm font-medium text-gray-900 whitespace-nowrap' },
                    { value: student.email, className: 'px-4 py-3 text-sm text-gray-700 whitespace-nowrap' },
                    { value: student.phone, className: 'px-4 py-3 text-sm text-gray-700 whitespace-nowrap' },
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

                actionGroup.appendChild(createLink(
                    'View',
                    `/students/${encodeURIComponent(student.id)}`,
                    'inline-flex items-center px-2.5 py-1.5 rounded-md text-xs font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors'
                ));
                actionGroup.appendChild(createLink(
                    'Edit',
                    `/students/${encodeURIComponent(student.id)}/edit`,
                    'inline-flex items-center px-2.5 py-1.5 rounded-md text-xs font-medium text-blue-700 bg-blue-50 border border-blue-200 hover:bg-blue-100 transition-colors'
                ));

                const form = document.createElement('form');
                form.action = `/students/${encodeURIComponent(student.id)}`;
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
                studentTableBody.appendChild(row);
            });
        }

        function updateStudentPagination(currentPage, lastPage) {
            studentPrevious.disabled = currentPage === 1;
            studentNext.disabled = currentPage === lastPage;
            studentPage.textContent = `Page ${currentPage}`;
        }

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();
            const params = new URLSearchParams();
            params.set('search', studentSearch.value);
            params.set('page', page);

            try {
                const response = await fetch(`{{ route('students.data') }}?${params.toString()}`, {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                let data;
                try {
                    data = await response.json();
                } catch (error) {
                    throw new Error('The server returned invalid JSON');
                }

                renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                studentTableBody.replaceChildren();
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 5;
                cell.className = 'px-4 py-8 text-center text-sm text-red-600';
                cell.textContent = 'Unable to load students. Please try again.';
                row.appendChild(cell);
                studentTableBody.appendChild(row);
                updateStudentPagination(currentStudentPage, lastStudentPage);
            }
        }

        studentNext.addEventListener('click', () => {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        studentPrevious.addEventListener('click', () => {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearch.addEventListener('input', () => {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });

        document.addEventListener('DOMContentLoaded', () => {
            loadStudents(1);
        });
    </script>

</x-layouts.app>
