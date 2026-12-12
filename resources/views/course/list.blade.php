<x-layouts.app title="Courses">
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    {{-- Workshop 5: search input --}}
    <div class="form-group search-box">
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." autocomplete="off">
        <p id="course-status" class="search-status"></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Owner (user_id)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>{{ $course->user?->name }} ({{ $course->user_id }})</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        const searchInput   = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseStatus  = document.querySelector('#course-status');
        const searchUrl     = @json(route('courses.search'));

        let searchTimeout;           // for debouncing
        let courseController = null; // AbortController for the latest request

        // Stop course names like <script> from being run as HTML
        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        async function searchCourses(search) {
            // Abort the previous request if it is still running
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            // Build URLSearchParams with the search term
            const params = new URLSearchParams({ search: search });

            courseStatus.textContent = 'Searching...';
            courseStatus.className = 'search-status';

            try {
                // Send a fetch request to the /courses/search route
                const response = await fetch(`${searchUrl}?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal,
                });

                // Handle server error responses (e.g. 401, 403, 500)
                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }

                const data = await response.json();

                // Update the table with the returned data
                if (data.courses.length === 0) {
                    courseResults.innerHTML = '<tr><td colspan="8">No courses found.</td></tr>';
                } else {
                    courseResults.innerHTML = data.courses.map(buildTableRow).join('');
                }

                courseStatus.textContent = search
                    ? `${data.courses.length} course(s) found for "${search}"`
                    : '';
            } catch (error) {
                // A cancelled (older) request is expected, so ignore it
                if (error.name === 'AbortError') {
                    return;
                }

                // Network failure or server error
                console.error(error);
                courseStatus.textContent = 'Could not load courses. Please check your connection and try again.';
                courseStatus.className = 'search-status search-error';
            }
        }

        // Debounced search: wait 300 ms after the user stops typing
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchCourses(this.value.trim());
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${course.duration} weeks</td>
                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>${escapeHtml(course.owner)} (${course.user_id})</td>
                    <td>
                        <a href="/courses/${course.id}">View</a>
                        <a href="/courses/${course.id}/edit">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline-form"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>
