<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    /**
     * List courses.
     * Admin sees every course; a normal user sees only their own.
     */
    public function index(Request $request): View
    {
        $courses = $request->user()->isAdmin()
            ? Course::with('user')->latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('courses.index', ['courses' => $courses]);
    }

    /**
     * Workshop 5: search courses by name and return them as JSON.
     * Called by the Fetch request on the courses page, e.g.
     * GET /courses/search?search=laravel
     *
     * Same rule as index(): admin searches every course,
     * a normal user only ever searches their own courses.
     */
    public function search(Request $request): JsonResponse
    {
        // Extract the search parameter (an empty search returns every allowed course)
        $search = trim((string) $request->query('search', ''));

        // Build the course query, limited to what this user is allowed to see
        $user = $request->user();

        $query = $user->isAdmin()
            ? Course::with('user')
            : $user->courses();

        // Courses whose name contains the search term
        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $courses = $query->latest()->get();

        // Return the matching courses as JSON
        return response()->json(
            $courses->map(fn (Course $course) => [
                'id' => $course->id,
                'code' => $course->code,
                'name' => $course->name,
                'credits' => $course->credits,
                'owner' => $user->isAdmin() ? ($course->user?->name ?? 'No owner') : null,
            ])
        );
    }

    /**
     * Show the form for creating a course.
     * An empty Course is passed so the shared _form works for create and edit.
     */
    public function create(): View
    {
        return view('courses.create', ['course' => new Course()]);
    }

    /**
     * Save a new course.
     * The owner is the logged-in user - user_id is never taken from the form.
     */
    public function store(Request $request): RedirectResponse
    {
        $course = $request->user()->courses()->create(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    /**
     * Show one course.
     */
    public function show(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('courses.show', ['course' => $course]);
    }

    /**
     * Show the form for editing a course.
     */
    public function edit(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', ['course' => $course]);
    }

    /**
     * Save changes to a course.
     */
    public function update(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules($course)));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    /**
     * Delete a course.
     */
    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    /**
     * Validation rules, written once and used by both store and update.
     * When updating, the course's own code is ignored by the unique check.
     */
    private function rules(?Course $course = null): array
    {
        return [
            'code' => [
                'required', 'string', 'max:20',
                Rule::unique('courses', 'code')->ignore($course?->id),
            ],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:1|max:60',
        ];
    }
}
