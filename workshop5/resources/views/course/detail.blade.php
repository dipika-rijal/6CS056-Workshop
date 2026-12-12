<x-layouts.app title="Course Details">
    <div class="detail-card">
        <div class="page-title-row">
            <h1>Course Details</h1>
            <a href="{{ route('courses.edit', $course) }}" class="btn">Edit Course</a>
        </div>

        <div class="card">
            <p><strong>ID:</strong> {{ $course->id }}</p>
            <p><strong>Name:</strong> {{ $course->name }}</p>
            @if(auth()->user()->is_admin())
                <p><strong>Owner:</strong> {{ $course->user?->name ?? 'N/A' }}</p>
            @endif
            <p><strong>Description:</strong> {{ $course->description ?: 'No description provided.' }}</p>
            <p><strong>Duration:</strong> {{ $course->duration }} weeks</p>
            <p><strong>Fee:</strong> {{ number_format($course->fee, 2) }}</p>
            <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
            <p><strong>Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>

            <div class="actions-row">
                <a href="{{ route('courses.index') }}">Back to Courses</a>
            </div>
        </div>
    </div>
</x-layouts.app>