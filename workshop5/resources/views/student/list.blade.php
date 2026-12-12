<x-layouts.app title="Students">
    <div class="page-title-row">
        <h1>Students</h1>
        <a href="{{ route('students.create') }}" class="btn">Create Student</a>
    </div>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email, or phone..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <div class="pagination-controls" id="pagination-controls">
        <button type="button" class="btn" id="previous-page" disabled>Previous</button>
        <span id="page-info">Page 1 of 1</span>
        <button type="button" class="btn" id="next-page" disabled>Next</button>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('student-search');
        const tbody = document.querySelector('table tbody');
        const previousBtn = document.getElementById('previous-page');
        const nextBtn = document.getElementById('next-page');
        const pageInfo = document.getElementById('page-info');

        if (!input || !tbody || !previousBtn || !nextBtn || !pageInfo) return;

        const dataUrl = @json(route('students.data'));
        const baseUrl = @json(url('/students'));
        const csrfToken = @json(csrf_token());

        let searchTimer = null;
        let studentController = null;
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

        function renderStudents(students) {
            if (!Array.isArray(students) || students.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5">No students found.</td></tr>';
                return;
            }

            tbody.innerHTML = students.map(student => {
                const id = encodeURIComponent(student.id);

                return `
                    <tr>
                        <td>${escapeHTML(student.id)}</td>
                        <td>${escapeHTML(student.name)}</td>
                        <td>${escapeHTML(student.email)}</td>
                        <td>${escapeHTML(student.phone)}</td>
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

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            const url = `${dataUrl}?search=${encodeURIComponent(input.value)}&page=${page}`;

            try {
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error('Failed to load students');
                }

                const data = await response.json();
                currentPage = data.current_page;
                lastPage = data.last_page;

                renderStudents(data.students);
                updatePagination();
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                tbody.innerHTML = '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
            }
        }

        input.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => loadStudents(1), 300);
        });

        previousBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                loadStudents(currentPage - 1);
            }
        });

        nextBtn.addEventListener('click', () => {
            if (currentPage < lastPage) {
                loadStudents(currentPage + 1);
            }
        });

        loadStudents(1);
    });
    </script>
</x-layouts.app>