
<x-layouts.app title="Students">

    <h1 class="mb-4">Students</h1>

    <div class="form-group mb-3">
        <a href="{{ route('students.create') }}" class="btn">
            Create Student
        </a>
    </div>

    <div class="form-group mb-3">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Date of Birth</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next">Next</button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value;

            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const params = new URLSearchParams();
            params.set('search', search);
            params.set('page', page);

            try {
                const response = await fetch(`{{ route('students.data') }}?${params.toString()}`, {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const data = await response.json();

                renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student load failed:', error);
                document.querySelector('#student-table-body').innerHTML = `
                    <tr>
                        <td colspan="5">Unable to load students. Please try again.</td>
                    </tr>
                `;
            }
        }

        function renderStudents(data) {
            const tbody = document.querySelector('#student-table-body');
            let studentTableRows = '';

            if (data.students.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
                return;
            }

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone ?? '')}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
                            <form action="/students/${student.id}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${getCsrfToken()}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn">Delete</button>
=======

        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>{{ $student->address ?? 'N/A' }}</td>
                    <td>{{ $student->date_of_birth ?? 'N/A' }}</td>
                    <td>
                        <a href="{{ route('students.show', $student) }}">View</a>
                        |
                        <a href="{{ route('students.edit', $student) }}">Edit</a>
                        |
                        <form action="{{ route('students.destroy', $student) }}"
                              method="POST" class="inline-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Are you sure you want to delete this student?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('student-search');
        const tbody = document.querySelector('table tbody');
        const table = document.querySelector('table');

        if (!input || !tbody || !table) return;

        const dataUrl = @json(route('students.data'));
        const baseUrl = @json(url('/students'));
        const csrfToken = @json(csrf_token());

        let timer = null;
        let controller = null;
        let currentPage = 1;
        let lastPage = 1;

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;',
                '"': '&quot;', "'": '&#039;'
            })[char]);
        }

        const pagination = document.createElement('div');
        pagination.style.marginTop = '15px';
        pagination.innerHTML = `
            <button type="button" id="previous-page">Previous</button>
            <span id="page-info"></span>
            <button type="button" id="next-page">Next</button>
        `;
        table.after(pagination);

        function updatePagination() {
            document.getElementById('page-info').textContent =
                ` Page ${currentPage} of ${lastPage} `;

            document.getElementById('previous-page').disabled =
                currentPage <= 1;

            document.getElementById('next-page').disabled =
                currentPage >= lastPage;
        }

        function renderStudents(students) {
            if (students.length === 0) {
                tbody.innerHTML =
                    '<tr><td colspan="6">No students found.</td></tr>';
                return;
            }

            tbody.innerHTML = students.map(student => {
                const id = encodeURIComponent(student.id);

                return `
                    <tr>
                        <td>${escapeHTML(student.name)}</td>
                        <td>${escapeHTML(student.email)}</td>
                        <td>${escapeHTML(student.phone)}</td>
                        <td>${escapeHTML(student.address || 'N/A')}</td>
                        <td>${escapeHTML(student.date_of_birth || 'N/A')}</td>
                        <td>
                            <a href="${baseUrl}/${id}">View</a> |
                            <a href="${baseUrl}/${id}/edit">Edit</a> |
                            <form action="${baseUrl}/${id}" method="POST"
                                  class="inline-form"
                                  onsubmit="return confirm('Delete this student?')">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit">Delete</button>

                            </form>
                        </td>
                    </tr>
                `;

            });

            tbody.innerHTML = studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage === lastStudentPage;
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        function getCsrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
        }

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage >= lastStudentPage) {
                return;
            }

            loadStudents(currentStudentPage + 1);
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage <= 1) {
                return;
            }

            loadStudents(currentStudentPage - 1);
        });

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>

            }).join('');
        }

        async function loadStudents(page = 1) {
            if (controller) controller.abort();
            controller = new AbortController();

            try {
                const response = await fetch(
                    `${dataUrl}?search=${encodeURIComponent(input.value)}&page=${page}`,
                    {
                        headers: { 'Accept': 'application/json' },
                        signal: controller.signal
                    }
                );

                if (!response.ok) throw new Error('Search failed');

                const data = await response.json();

                currentPage = data.current_page;
                lastPage = data.last_page;

                renderStudents(data.students);
                updatePagination();

            } catch (error) {
                if (error.name === 'AbortError') return;

                tbody.innerHTML =
                    '<tr><td colspan="6">Unable to load students. Please try again.</td></tr>';
            }
        }

        input.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => loadStudents(1), 300);
        });

        document.getElementById('previous-page').addEventListener('click', () => {
            if (currentPage > 1) loadStudents(currentPage - 1);
        });

        document.getElementById('next-page').addEventListener('click', () => {
            if (currentPage < lastPage) loadStudents(currentPage + 1);
        });

        loadStudents(1);
    });
    </script>


</x-layouts.app>
