<x-layouts.app title="Student Details">
    <div class="mx-auto w-full max-w-3xl">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-bold text-slate-900">Student Details</h1>
            <a href="{{ route('students.edit', $student) }}"
               class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700">
                Edit Student
            </a>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold tracking-wider text-slate-500 uppercase">ID</dt>
                    <dd class="mt-1 text-base font-medium text-slate-900">{{ $student->id }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Name</dt>
                    <dd class="mt-1 text-base font-semibold text-slate-900">{{ $student->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Email</dt>
                    <dd class="mt-1 text-base font-medium text-slate-900">{{ $student->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Phone</dt>
                    <dd class="mt-1 text-base font-medium text-slate-900">{{ $student->phone }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Date of Birth</dt>
                    <dd class="mt-1 text-base font-medium text-slate-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not provided.' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Age</dt>
                    <dd class="mt-1 text-base font-medium text-slate-900">{{ $student->age ?? 'Not available' }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Address</dt>
                    <dd class="mt-1 text-base text-slate-700">{{ $student->address ?: 'Not provided.' }}</dd>
                </div>
            </dl>

            <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-slate-200 pt-6">
                <a href="{{ route('students.index') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                    Back to Students
                </a>
            </div>
        </div>
    </div>
</x-layouts.app>