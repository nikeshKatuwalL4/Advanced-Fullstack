<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Students belong to the training institute, not to one staff member,
 * so every logged-in user has full access (no ownership gate here).
 */
class StudentController extends Controller
{
    /**
     * How many students are shown on one page.
     */
    private const PER_PAGE = 5;

    /**
     * Workshop 5: only return the page.
     * No students are loaded here - the page's JavaScript fetches them
     * from data() straight after it loads.
     */
    public function index(): View
    {
        return view('students.index');
    }

    /**
     * Workshop 5: search + paginate students and return them as JSON.
     * Used for the first load, for searching and for changing pages, e.g.
     * GET /students/data?page=1
     * GET /students/data?search=john&page=2
     */
    public function data(Request $request): JsonResponse
    {
        // Get the search term from the request
        $search = trim((string) $request->query('search', ''));

        // Get the requested page (never below 1)
        $page = max(1, (int) $request->query('page', 1));

        // Create a Student query
        $query = Student::query();

        // Apply the search condition if a search term exists (name or email)
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        // Work out the last page from the total number of matching students
        // e.g. 47 students / 10 per page = 5 pages. Always at least 1 page.
        $total = $query->count();
        $lastPage = max(1, (int) ceil($total / self::PER_PAGE));

        // Asking for a page past the end gives the last page instead
        $page = min($page, $lastPage);

        // Apply pagination using skip() and take()
        $students = $query
            ->orderByDesc('id')
            ->skip(($page - 1) * self::PER_PAGE)
            ->take(self::PER_PAGE)
            ->get();

        // Return the students and pagination information as JSON
        return response()->json([
            'students' => $students->map(fn (Student $student) => [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'phone' => $student->phone,
                'age' => $student->age,
            ]),
            'current_page' => $page,
            'last_page' => $lastPage,
            'total' => $total,
        ]);
    }

    /**
     * Show the form for creating a student.
     * An empty Student is passed so the shared _form works for create and edit.
     */
    public function create(): View
    {
        return view('students.create', ['student' => new Student()]);
    }

    /**
     * Save a new student.
     */
    public function store(Request $request): RedirectResponse
    {
        $student = Student::create($request->validate($this->rules()));

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    /**
     * Show one student.
     */
    public function show(Student $student): View
    {
        return view('students.show', ['student' => $student]);
    }

    /**
     * Show the form for editing a student.
     */
    public function edit(Student $student): View
    {
        return view('students.edit', ['student' => $student]);
    }

    /**
     * Save changes to a student.
     */
    public function update(Request $request, Student $student): RedirectResponse
    {
        $student->update($request->validate($this->rules($student)));

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    /**
     * Delete a student.
     */
    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    /**
     * Validation rules, written once and used by both store and update.
     * When updating, the student's own email is ignored by the unique check.
     */
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
