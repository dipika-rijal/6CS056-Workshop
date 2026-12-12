<x-layouts.app title="Create Student">
    <div class="form-card">
        <h1>Create Student</h1>

        <div class="card">
            <form action="{{ route('students.store') }}" method="POST">
                @csrf
                <x-students.form :student="new \App\Models\Student()" />
                <div class="actions-row">
                    <button type="submit" class="btn">Create Student</button>
                    <a href="{{ route('students.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>