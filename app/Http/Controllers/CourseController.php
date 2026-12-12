<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request )
    {
         = ->user();

         = ->is_admin() ? Course::with('user') : ->courses();

         = ->latest()->get();

        return view('course.list', ['courses' => ]);
    }

    public function search(Request )
    {
         = ->user();

        // Authorization: normal users search only their own courses, admins search all
         = ->is_admin()
            ? Course::query()
            : ->courses()->query();

         = ->query('search', '');

        if ( !== '') {
            ->where('name', 'like', '%' .  . '%');
        }

         = ->latest()->get();

        return response()->json();
    }

    public function search(Request $request)
    {
        $search = $request->query('search', '');

        $query = Course::query();

        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $courses = $query->latest()->get();

        return response()->json($courses);
    }

    public function search(Request $request)
    {
        $search = $request->query('search', '');

        $query = Course::query();

        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $courses = $query->latest()->get();

        return response()->json($courses);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request )
    {
         = ->validate(->rules());

         = ->user()->courses()->create();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course ' . ->name + ' created successfully!');
    }

    public function show(Course )
    {
        Gate::authorize('manage-course', );

        return view('course.detail', ['course' => ]);
    }

    public function edit(Course )
    {
        Gate::authorize('manage-course', );

        return view('course.edit', ['course' => ]);
    }

    public function update(Request , Course )
    {
        Gate::authorize('manage-course', );

        ->update(->validate(->rules()));

        return redirect()
            ->route('courses.show', )
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course )
    {
        Gate::authorize('manage-course', );

        ->delete();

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
