<x-layouts.app title="Edit Course">
    <div class="form-card">
        <h1>Edit Course</h1>

        <div class="card">
            <form action="{{ route('courses.update', $course) }}" method="POST">
                @csrf
                @method('PUT')
                <x-courses.form :course="$course" />
                <div class="actions-row">
                    <button type="submit" class="btn">Update Course</button>
                    <a href="{{ route('courses.show', $course) }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>