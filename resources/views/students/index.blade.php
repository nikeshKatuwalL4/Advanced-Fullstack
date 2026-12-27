<x-layouts.app title="Students">

    <x-page-header
        title="All Students"
        description="Students are shared by all staff of the training institute">
        <x-button :href="route('students.create')">
            + Add Student
        </x-button>
    </x-page-header>

    {{-- Workshop 6: the listing sits in a white panel --}}
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">

        {{-- Workshop 5: search box (JavaScript below sends it to /students/data) --}}
        <div class="border-b border-gray-200 p-4 lg:px-6">
            <label for="student-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search Students</label>
            <input
                type="search"
                id="student-search"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 sm:max-w-sm"
                placeholder="Search students by name or email..."
                autocomplete="off">
        </div>

        {{-- Workshop 6: on narrow screens the table scrolls sideways instead of squashing --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[720px] text-left text-sm">

                <thead class="border-b border-gray-200 bg-gray-50 text-xs font-semibold tracking-wide text-gray-500 uppercase">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap lg:px-6">ID</th>
                        <th class="px-4 py-3 whitespace-nowrap lg:px-6">Name</th>
                        <th class="px-4 py-3 whitespace-nowrap lg:px-6">Email</th>
                        <th class="px-4 py-3 whitespace-nowrap lg:px-6">Phone</th>
                        <th class="px-4 py-3 whitespace-nowrap lg:px-6">Age</th>
                        <th class="px-4 py-3 whitespace-nowrap lg:px-6">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>

            </table>

        </div>

        {{-- Previous / Next buttons, controlled by JavaScript (IDs and button types unchanged) --}}
        <div id="student-pagination" class="flex items-center justify-between gap-3 border-t border-gray-200 px-4 py-3 lg:px-6">
            <x-button
                type="button"
                id="student-previous"
                variant="outline"
                size="sm"
                disabled>
                Previous
            </x-button>

            <span id="student-page" class="text-sm text-gray-600">
                Page 1
            </span>

            <x-button
                type="button"
                id="student-next"
                variant="outline"
                size="sm">
                Next
            </x-button>
        </div>

    </div>

    <script>
        // ------------------------------------------------------------------
        // Workshop 5: student pagination and search with the Fetch API
        // ------------------------------------------------------------------

        // Workshop 6: Tailwind classes for the rows JavaScript builds.
        // They match the small buttons of the button component, so they look like the buttons on every other page.
        const CELL = 'px-4 py-3 whitespace-nowrap lg:px-6';
        const BUTTON_SM = 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-md font-medium whitespace-nowrap transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 px-3 py-1.5 text-sm';
        const BUTTON_OUTLINE = `${BUTTON_SM} border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 focus-visible:ring-gray-400`;
        const BUTTON_SECONDARY = `${BUTTON_SM} border border-gray-300 bg-gray-100 text-gray-800 hover:bg-gray-200 focus-visible:ring-gray-400`;
        const BUTTON_DANGER = `${BUTTON_SM} border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 focus-visible:ring-red-500`;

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
                        <td colspan="6" class="px-4 py-12 lg:px-6">
                            <div class="max-w-68 md:max-w-none md:text-center">
                                <p class="text-sm font-semibold text-red-600">Could not load students</p>
                                <p class="mt-1 text-sm text-gray-500">Something went wrong. Please check your connection and try again.</p>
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
                        <td colspan="6" class="px-4 py-12 lg:px-6">
                            <div class="max-w-68 md:max-w-none md:text-center">
                                <p class="text-sm font-semibold text-gray-900">No students found</p>
                                <p class="mt-1 text-sm text-gray-500">${search !== ''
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
                    <tr class="hover:bg-gray-50">
                        <td class="${CELL} text-gray-500">${student.id}</td>
                        <td class="${CELL} font-semibold text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="${CELL} text-gray-700">${escapeHtml(student.email)}</td>
                        <td class="${CELL} text-gray-700">${escapeHtml(student.phone)}</td>
                        <td class="${CELL} text-gray-700">${student.age ?? 'Not set'}</td>
                        <td class="${CELL}">
                            <div class="flex items-center gap-2">
                                <a href="/students/${student.id}" class="${BUTTON_OUTLINE}">View</a>
                                <a href="/students/${student.id}/edit" class="${BUTTON_SECONDARY}">Edit</a>
                                <form action="/students/${student.id}" method="POST" class="inline-flex"
                                    onsubmit="return confirm('Delete this student?')">
                                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="${BUTTON_DANGER}">Delete</button>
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
