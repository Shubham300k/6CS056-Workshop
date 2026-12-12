<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    {{-- Workshop 5: search input --}}
    <div class="form-group search-box">
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students by name, email or phone..." autocomplete="off">
        <p id="student-status" class="search-status"></p>
    </div>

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
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    {{-- Workshop 5: pagination controls --}}
    <div id="student-pagination" class="pagination">
        <button type="button" id="student-previous" class="btn" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="btn">Next</button>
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
            studentStatus.className = 'search-status';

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
                studentStatus.className = 'search-status search-error';
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            let studentTableRows = '';

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
                            <form action="/students/${student.id}" method="POST" class="inline-form"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn">Delete</button>
                            </form>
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
