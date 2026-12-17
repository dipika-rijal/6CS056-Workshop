<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Courses</h1>
            <p class="mt-1 text-sm text-slate-600">Browse, search, and manage available training courses.</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700">
            Create Course
        </a>
    </div>

    <div class="mb-6 max-w-md space-y-1.5">
        <label for="course-search" class="block text-sm font-medium text-slate-700">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-xs placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none"
        >
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold tracking-wider text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3.5 whitespace-nowrap">ID</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">Name</th>
                        @if(auth()->user()->is_admin())
                            <th class="px-4 py-3.5 whitespace-nowrap">Owner</th>
                        @endif
                        <th class="px-4 py-3.5 whitespace-nowrap">Duration</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">Fee</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">Difficulty</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">Active</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($courses as $course)
                        <tr class="transition-colors hover:bg-slate-50">
                            <td class="px-4 py-3.5 whitespace-nowrap text-slate-600">{{ $course->id }}</td>
                            <td class="px-4 py-3.5 font-medium whitespace-nowrap text-slate-900">{{ $course->name }}</td>
                            @if(auth()->user()->is_admin())
                                <td class="px-4 py-3.5 whitespace-nowrap text-slate-600">{{ $course->user?->name ?? 'N/A' }}</td>
                            @endif
                            <td class="px-4 py-3.5 whitespace-nowrap text-slate-600">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-slate-600">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-slate-600">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-slate-600">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="inline-flex items-center rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-50">
                                        View
                                    </a>
                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="inline-flex items-center rounded-md bg-blue-50 px-2.5 py-1.5 text-xs font-medium text-blue-700 transition-colors hover:bg-blue-100">
                                        Edit
                                    </a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->is_admin() ? 8 : 7 }}" class="px-4 py-8 text-center text-slate-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center justify-between gap-3" id="pagination-controls">
        <button type="button"
                class="inline-flex cursor-pointer items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50"
                id="previous-page" disabled>
            Previous
        </button>
        <span id="page-info" class="text-sm font-medium text-slate-600">Page 1 of 1</span>
        <button type="button"
                class="inline-flex cursor-pointer items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50"
                id="next-page" disabled>
            Next
        </button>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('course-search');
        const tbody = document.querySelector('table tbody');
        const previousBtn = document.getElementById('previous-page');
        const nextBtn = document.getElementById('next-page');
        const pageInfo = document.getElementById('page-info');

        if (!input || !tbody || !previousBtn || !nextBtn || !pageInfo) return;

        const searchUrl = @json(route('courses.search'));
        const baseUrl = @json(url('/courses'));
        const csrfToken = @json(csrf_token());
        const isAdmin = @json(auth()->user()->is_admin());
        const colSpan = isAdmin ? 8 : 7;

        let searchTimer = null;
        let courseController = null;
        let currentPage = 1;
        let lastPage = 1;

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);
        }

        function updatePagination() {
            pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;
            previousBtn.disabled = currentPage <= 1;
            nextBtn.disabled = currentPage >= lastPage;
        }

        function renderCourses(courses) {
            if (!Array.isArray(courses) || courses.length === 0) {
                tbody.innerHTML = `<tr><td colspan="${colSpan}" class="px-4 py-8 text-center text-slate-500">No courses found.</td></tr>`;
                return;
            }

            tbody.innerHTML = courses.map(course => {
                const id = encodeURIComponent(course.id);
                const ownerCell = isAdmin
                    ? `<td class="px-4 py-3.5 whitespace-nowrap text-slate-600">${escapeHTML(course.user?.name ?? 'N/A')}</td>`
                    : '';

                return `
                    <tr class="transition-colors hover:bg-slate-50">
                        <td class="px-4 py-3.5 whitespace-nowrap text-slate-600">${escapeHTML(course.id)}</td>
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-slate-900">${escapeHTML(course.name)}</td>
                        ${ownerCell}
                        <td class="px-4 py-3.5 whitespace-nowrap text-slate-600">${escapeHTML(course.duration)} weeks</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-slate-600">${Number(course.fee).toFixed(2)}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-slate-600">${escapeHTML(course.difficulty)}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-slate-600">${course.is_active ? 'Yes' : 'No'}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <a href="${baseUrl}/${id}"
                                   class="inline-flex items-center rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-50">View</a>
                                <a href="${baseUrl}/${id}/edit"
                                   class="inline-flex items-center rounded-md bg-blue-50 px-2.5 py-1.5 text-xs font-medium text-blue-700 transition-colors hover:bg-blue-100">Edit</a>
                                <form action="${baseUrl}/${id}" method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this record?')">
                                    <input type="hidden" name="_token" value="${csrfToken}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit"
                                            class="inline-flex cursor-pointer items-center rounded-md bg-red-600 px-2.5 py-1.5 text-xs font-medium text-white transition-colors hover:bg-red-700">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        async function searchCourses(page = 1) {
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            try {
                const url = `${searchUrl}?search=${encodeURIComponent(input.value)}&page=${page}`;
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error('Failed to load courses');
                }

                const data = await response.json();
                currentPage = data.current_page;
                lastPage = data.last_page;

                renderCourses(data.courses);
                updatePagination();
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                tbody.innerHTML = `<tr><td colspan="${colSpan}" class="px-4 py-8 text-center text-red-600">Unable to load courses. Please try again.</td></tr>`;
            }
        }

        input.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => searchCourses(1), 300);
        });

        previousBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                searchCourses(currentPage - 1);
            }
        });

        nextBtn.addEventListener('click', () => {
            if (currentPage < lastPage) {
                searchCourses(currentPage + 1);
            }
        });

        searchCourses(1);
    });
    </script>
</x-layouts.app>