<x-layouts.app title="Course Details">
    <div class="mx-auto w-full max-w-3xl">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-bold text-slate-900">Course Details</h1>
            <a href="{{ route('courses.edit', $course) }}"
               class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700">
                Edit Course
            </a>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold tracking-wider text-slate-500 uppercase">ID</dt>
                    <dd class="mt-1 text-base font-medium text-slate-900">{{ $course->id }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Name</dt>
                    <dd class="mt-1 text-base font-semibold text-slate-900">{{ $course->name }}</dd>
                </div>
                @if(auth()->user()->is_admin())
                    <div>
                        <dt class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Owner</dt>
                        <dd class="mt-1 text-base font-medium text-slate-900">{{ $course->user?->name ?? 'N/A' }}</dd>
                    </div>
                @endif
                <div>
                    <dt class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Duration</dt>
                    <dd class="mt-1 text-base font-medium text-slate-900">{{ $course->duration }} weeks</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Fee</dt>
                    <dd class="mt-1 text-base font-medium text-slate-900">{{ number_format($course->fee, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Difficulty</dt>
                    <dd class="mt-1 text-base font-medium text-slate-900">{{ $course->difficulty }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Active</dt>
                    <dd class="mt-1 text-base font-medium text-slate-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Description</dt>
                    <dd class="mt-1 text-base text-slate-700">{{ $course->description ?: 'No description provided.' }}</dd>
                </div>
            </dl>

            <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-slate-200 pt-6">
                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                    Back to Courses
                </a>
            </div>
        </div>
    </div>
</x-layouts.app>