<x-layouts.app title="Course Details">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">{{ $course->name }}</h1>
        <p class="mt-1 text-sm text-gray-500">Course details</p>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        {{-- Mobile: one column. md and up: two columns --}}
        <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">ID</dt>
                <dd class="mt-1 text-gray-900">{{ $course->id }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $course->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Fee</dt>
                <dd class="mt-1 text-lg font-semibold text-gray-900">Rs. {{ number_format($course->fee, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                <dd class="mt-1 text-gray-900">{{ $course->duration }} weeks</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                <dd class="mt-1 text-gray-900">{{ $course->difficulty }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Active</dt>
                <dd class="mt-1 text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Owner</dt>
                <dd class="mt-1 text-gray-900">{{ $course->user?->name }} (user_id: {{ $course->user_id }})</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 text-gray-900">{{ $course->description ?: '—' }}</dd>
            </div>
        </dl>
    </div>

    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
        <a href="{{ route('courses.edit', $course) }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Edit Course</a>
        <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Back to Courses</a>
    </div>
</x-layouts.app>
