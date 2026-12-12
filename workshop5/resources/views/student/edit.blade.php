<x-layouts.app title="Edit Student">
    <div class="form-card">
        <h1>Edit Student</h1>

        <div class="card">
            <form action="{{ route('students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')
                <x-students.form :student="$student" />
                <div class="actions-row">
                    <button type="submit" class="btn">Update Student</button>
                    <a href="{{ route('students.show', $student) }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>