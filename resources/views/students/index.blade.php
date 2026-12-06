<x-layouts.app title="Students">

    <x-page-header
        title="All Students"
        description="Students are shared by all staff of the training institute">
        <a href="{{ route('students.create') }}"
            class="btn btn-primary">
            + Add Student
        </a>
    </x-page-header>

    <div class="card">

        {{-- Workshop 5: search box (JavaScript below sends it to /students/data) --}}
        <div class="form-group search-box">
            <label for="student-search" class="form-label">Search Students</label>
            <input
                type="search"
                id="student-search"
                class="form-control"
                placeholder="Search students by name or email..."
                autocomplete="off">
        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Age</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>

            </table>

        </div>

        {{-- Previous / Next buttons, controlled by JavaScript --}}
        <div id="student-pagination" class="pagination">
            <button
                type="button"
                id="student-previous"
                class="btn btn-outline"
                disabled>
                Previous
            </button>

            <span id="student-page" class="page-label">
                Page 1
            </span>

            <button
                type="button"
                id="student-next"
                class="btn btn-outline">
                Next
            </button>
        </div>

    </div>

    <script>
        // ------------------------------------------------------------------
        // Workshop 5: student pagination and search with the Fetch API
        // ------------------------------------------------------------------

        // Pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null; // AbortController of the request in progress
        let studentSearchTimeout;      // used for debouncing

        const studentTableBody = document.querySelector('#student-table-body');
        const studentSearchInput = document.querySelector('#student-search');

        async function loadStudents(page = 1) {
            // Get the current search value
            const search = studentSearchInput.value.trim();

            // Build the URL containing search and page,
            // e.g. /students/data?search=john&page=1
            const params = new URLSearchParams();
            if (search !== '') {
                params.append('search', search);
            }
            params.append('page', page);
            const url = `{{ route('students.data') }}?${params}`;

            // Abort the previous request
            if (studentController) {
                studentController.abort();
            }

            // Create a new AbortController
            studentController = new AbortController();

            try {
                // Send the Fetch request
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal,
                });

                // Check whether the response was successful
                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }

                // Convert the response to JSON
                const data = await response.json();

                // Render the students
                studentTableBody.innerHTML = renderStudents(data, search);

                // Update the pagination state variables and the controls
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);

            } catch (error) {
                // A cancelled request is expected: a newer request replaced it
                if (error.name === 'AbortError') {
                    return;
                }

                // Handle a genuine request error (network failure or server error)
                console.error('Loading students failed:', error);
                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="6">
                            <div class="empty-state is-error">
                                <h3>Could not load students</h3>
                                <p>Something went wrong. Please check your connection and try again.</p>
                            </div>
                        </td>
                    </tr>
                `;
            }
        }

        // Turns the student data into table rows (HTML)
        function renderStudents(data, search = '') {
            let studentTableRows = '';

            if (data.students.length === 0) {
                studentTableRows = `
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <h3>No students found</h3>
                                <p>${search !== ''
                                    ? `No student name or email matches "${escapeHtml(search)}".`
                                    : 'Add your first student to get started.'}</p>
                            </div>
                        </td>
                    </tr>
                `;
                return studentTableRows;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td><strong>${escapeHtml(student.name)}</strong></td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>${student.age ?? 'Not set'}</td>
                        <td>
                            <div class="actions">
                                <a href="/students/${student.id}" class="btn btn-outline">View</a>
                                <a href="/students/${student.id}/edit" class="btn btn-secondary">Edit</a>
                                <form action="/students/${student.id}" method="POST" class="inline-form"
                                    onsubmit="return confirm('Delete this student?')">
                                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        // Updates the Previous / Next buttons and the page label
        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            // Disable Previous on the first page
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display the current page
            pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        // Student names and emails are typed by users, so escape them
        // before putting them into HTML (stops HTML/script injection)
        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        // Load the first page as soon as the page is ready
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        // Next button
        document
            .querySelector('#student-next')
            .addEventListener('click', function () {
                // Make sure the current page is not already the last page
                if (currentStudentPage >= lastStudentPage) {
                    return;
                }

                // Load the next page
                loadStudents(currentStudentPage + 1);
            });

        // Previous button
        document
            .querySelector('#student-previous')
            .addEventListener('click', function () {
                // Make sure the current page is not page 1
                if (currentStudentPage <= 1) {
                    return;
                }

                // Load the previous page
                loadStudents(currentStudentPage - 1);
            });

        // Debounced search: wait until the user stops typing for 300 ms
        document
            .querySelector('#student-search')
            .addEventListener('input', function () {
                // Cancel the previous timeout
                clearTimeout(studentSearchTimeout);

                // Start a new timeout, then load page 1
                // (a new search always starts from page 1)
                studentSearchTimeout = setTimeout(function () {
                    loadStudents(1);
                }, 300);
            });
    </script>

</x-layouts.app>
