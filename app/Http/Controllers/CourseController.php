<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = $request->user()->role === 'admin'
            ? Course::with('user')->latest()->get()
            : $request->user()->courses()->with('user')->latest()->get();

        return view('course.list', ['courses' => $courses]);
    }

    /**
     * Workshop 5: search courses by name and return JSON.
     * Example: /courses/search?search=laravel
     */
    public function search(Request $request)
    {
        // Extract the search parameter
        $search = trim((string) $request->query('search', ''));

        // Build the course query:
        // admin searches all courses, a normal user only their own
        $query = $request->user()->role === 'admin'
            ? Course::query()
            : $request->user()->courses();

        // Courses whose name contains the search term
        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $courses = $query->with('user')->latest()->get();

        // Return the matching courses as JSON
        return response()->json([
            'courses' => $courses->map(fn (Course $course) => [
                'id'         => $course->id,
                'name'       => $course->name,
                'duration'   => $course->duration,
                'fee'        => (float) $course->fee,
                'difficulty' => $course->difficulty,
                'is_active'  => $course->is_active,
                'user_id'    => $course->user_id,
                'owner'      => $course->user?->name,
            ]),
        ]);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        // Owner comes from the logged-in user, never from the form
        $course = $request->user()->courses()->create($request->validate($this->rules()));

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration'    => 'required|integer|min:1',
            'fee'         => 'required|numeric|min:0',
            'difficulty'  => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active'   => 'boolean',
        ];
    }
}
