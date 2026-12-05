<x-layouts.app title="Courses">
    <div class="page-title-row">
        <h1>Courses</h1>
        <a href="{{ route('courses.create') }}" class="btn">Create Course</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                @if(auth()->user()->is_admin())
                    <th>Owner</th>
                @endif
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    @if(auth()->user()->is_admin())
                        <td>{{ $course->user?->name ?? 'N/A' }}</td>
                    @endif
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->is_admin() ? 8 : 7 }}">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts.app>