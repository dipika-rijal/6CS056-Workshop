<x-layouts.app title="Edit Course">
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-slate-900">Edit Course</h1>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                <x-courses.form :course="$course" />
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <button type="submit"
                            class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700">
                        Update Course
                    </button>
                    <a href="{{ route('courses.show', $course) }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>