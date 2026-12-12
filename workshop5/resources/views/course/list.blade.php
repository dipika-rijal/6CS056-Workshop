<x-layouts.app title="Courses">
    <div class="page-title-row">
        <h1>Courses</h1>
        <a href="{{ route('courses.create') }}" class="btn">Create Course</a>
    </div>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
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

    <div class="pagination-controls" id="pagination-controls">
        <button type="button" class="btn" id="previous-page" disabled>Previous</button>
        <span id="page-info">Page 1 of 1</span>
        <button type="button" class="btn" id="next-page" disabled>Next</button>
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
                tbody.innerHTML = `<tr><td colspan="${colSpan}">No courses found.</td></tr>`;
                return;
            }

            tbody.innerHTML = courses.map(course => {
                const id = encodeURIComponent(course.id);
                const ownerCell = isAdmin
                    ? `<td>${escapeHTML(course.user?.name ?? 'N/A')}</td>`
                    : '';

                return `
                    <tr>
                        <td>${escapeHTML(course.id)}</td>
                        <td>${escapeHTML(course.name)}</td>
                        ${ownerCell}
                        <td>${escapeHTML(course.duration)} weeks</td>
                        <td>${Number(course.fee).toFixed(2)}</td>
                        <td>${escapeHTML(course.difficulty)}</td>
                        <td>${course.is_active ? 'Yes' : 'No'}</td>
                        <td>
                            <a href="${baseUrl}/${id}">View</a>
                            <a href="${baseUrl}/${id}/edit">Edit</a>
                            <form action="${baseUrl}/${id}" method="POST"
                                  class="inline-form"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn">Delete</button>
                            </form>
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

                tbody.innerHTML = `<tr><td colspan="${colSpan}">Unable to load courses. Please try again.</td></tr>`;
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