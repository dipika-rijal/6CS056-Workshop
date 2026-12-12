<x-layouts.app title="Create Course">
    <div class="form-card">
        <h1>Create Course</h1>

        <div class="card">
            <form action="{{ route('courses.store') }}" method="POST">
                @csrf
                <x-courses.form :course="new \App\Models\Course(['is_active' => true])" />
                <div class="actions-row">
                    <button type="submit" class="btn">Create Course</button>
                    <a href="{{ route('courses.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>