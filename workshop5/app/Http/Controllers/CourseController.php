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
        $user = $request->user();

        $query = $user->is_admin() ? Course::with('user') : $user->courses();

        $courses = $query->latest()->get();

        return view('course.list', ['courses' => $courses]);
    }

    public function search(Request $request)
    {
        $user = $request->user();
        $search = trim((string) $request->query('search', ''));
        $page = max((int) $request->query('page', 1), 1);
        $perPage = 10;

        $query = $user->is_admin() ? Course::with('user') : $user->courses();

        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $total = (clone $query)->count();
        $lastPage = max((int) ceil($total / $perPage), 1);

        if ($page > $lastPage) {
            $page = $lastPage;
        }

        $courses = $query
            ->latest()
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        return response()->json([
            'courses' => $courses,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $course = $request->user()->courses()->create($validated);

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
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1|max:520',
            'fee' => 'required|numeric|min:0|max:999999.99',
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => 'boolean',
        ];
    }
}