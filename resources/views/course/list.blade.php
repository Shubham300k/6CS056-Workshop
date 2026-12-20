<x-layouts.app title="Courses">
    {{-- Mobile: title and button stacked. md and up: side by side --}}
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Browse, search and manage your courses.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Create Course</a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
        {{-- Workshop 5 search input --}}
        <div class="border-b border-gray-200 p-4">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
            <input type="search" id="course-search" placeholder="Search by course name..." autocomplete="off"
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 sm:max-w-sm">
            <p id="course-status" class="mt-2 min-h-5 text-sm text-gray-500"></p>
        </div>

        {{-- Mobile: the table scrolls sideways instead of squashing --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px]">
                <thead class="border-b border-gray-200 bg-gray-50">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">ID</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Name</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Duration</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Fee</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Difficulty</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Active</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Owner (user_id)</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results">
                    @forelse($courses as $course)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $course->id }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 text-sm whitespace-nowrap">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-3 text-sm whitespace-nowrap">Rs. {{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 text-sm">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 text-sm">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-3 text-sm whitespace-nowrap">{{ $course->user?->name }} ({{ $course->user_id }})</td>
                            <td class="px-4 py-3 text-sm whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Edit</a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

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
            courseStatus.className = 'mt-2 min-h-5 text-sm text-gray-500';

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
                    courseResults.innerHTML = '<tr><td colspan="8" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td></tr>';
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
                courseStatus.className = 'mt-2 min-h-5 text-sm font-semibold text-red-600';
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
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-500">${course.id}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap">${course.duration} weeks</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 text-sm">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3 text-sm">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap">${escapeHtml(course.owner)} (${course.user_id})</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <a href="{{ url('courses') }}/${course.id}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">View</a>
                            <a href="{{ url('courses') }}/${course.id}/edit" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Edit</a>
                            <form action="{{ url('courses') }}/${course.id}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>
