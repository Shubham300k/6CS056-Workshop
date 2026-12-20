<x-layouts.app title="Create Student">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Create Student</h1>
        <p class="mt-1 text-sm text-gray-500">Add a new student to the institute.</p>
    </div>

    {{-- Full-width panel on mobile, max width on larger screens --}}
    <div class="w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <form action="{{ route('students.store') }}" method="POST" class="space-y-6">
            @csrf

            <x-students.form :student="new \App\Models\Student()" />

            <div class="flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Create Student</button>
                <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
