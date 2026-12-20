<x-layouts.app title="Students">
    {{-- Mobile: title and button stacked. md and up: side by side --}}
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Search and page through all students at the institute.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Create Student</a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
        {{-- Workshop 5 search input --}}
        <div class="border-b border-gray-200 p-4">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
            <input type="search" id="student-search" placeholder="Search students by name, email or phone..." autocomplete="off"
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 sm:max-w-sm">
            <p id="student-status" class="mt-2 min-h-5 text-sm text-gray-500"></p>
        </div>

        {{-- Mobile: the table scrolls sideways instead of squashing --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px]">
                <thead class="border-b border-gray-200 bg-gray-50">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">ID</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Name</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Email</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Phone</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        {{-- Workshop 5 pagination controls --}}
        <div id="student-pagination" class="flex items-center justify-between gap-3 border-t border-gray-200 p-4 sm:justify-start">
            <button type="button" id="student-previous" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-300" disabled>Previous</button>
            <span id="student-page" class="text-sm font-medium text-gray-700">Page 1</span>
            <button type="button" id="student-next" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-300">Next</button>
        </div>
    </div>

    <script>
        const studentDataUrl = @json(route('students.data'));
        const studentBody    = document.querySelector('#student-table-body');
        const studentStatus  = document.querySelector('#student-status');
        const studentSearch  = document.querySelector('#student-search');

        // Pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;  // AbortController for the latest request
        let studentSearchTimeout;      // for debouncing

        // Stop names like <script> from being run as HTML
        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        async function loadStudents(page = 1) {
            // Get the current search value
            const search = studentSearch.value.trim();

            // Build the URL containing search and page
            const params = new URLSearchParams({ page: page });
            if (search !== '') {
                params.append('search', search);
            }

            // Abort the previous request, then create a new AbortController
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            studentStatus.textContent = 'Loading...';
            studentStatus.className = 'mt-2 min-h-5 text-sm text-gray-500';

            try {
                // Send the Fetch request
                const response = await fetch(`${studentDataUrl}?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal,
                });

                // Check whether the response was successful
                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }

                // Convert the response to JSON
                const data = await response.json();

                // Render the students
                studentBody.innerHTML = renderStudents(data);

                // Update the pagination state and controls
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);

                studentStatus.textContent = search
                    ? `${data.total} student(s) found for "${search}"`
                    : `${data.total} student(s) in total`;
            } catch (error) {
                // A cancelled (older) request is expected, so ignore it
                if (error.name === 'AbortError') {
                    return;
                }

                // Handle a genuine request error
                console.error(error);
                studentStatus.textContent = 'Could not load students. Please check your connection and try again.';
                studentStatus.className = 'mt-2 min-h-5 text-sm font-semibold text-red-600';
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">No students found.</td>
                    </tr>
                `;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            let studentTableRows = '';

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-500">${student.id}</td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 text-sm">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 text-sm whitespace-nowrap">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3 text-sm whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <a href="{{ url('students') }}/${student.id}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">View</a>
                                <a href="{{ url('students') }}/${student.id}/edit" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Edit</a>
                                <form action="{{ url('students') }}/${student.id}" method="POST" class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this record?')">
                                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            // Disable Previous on the first page
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display the current page
            pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        // Load the first page when the page opens
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        // Next button
        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // Previous button
        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Debounced search, always starting from page 1
        studentSearch.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>
