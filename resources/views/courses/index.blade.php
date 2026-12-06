@php($isAdmin = auth()->user()->isAdmin())

<x-layouts.app title="Courses">

    <x-page-header
        title="{{ $isAdmin ? 'All Courses' : 'My Courses' }}"
        description="{{ $isAdmin ? 'As admin you can see and manage every course' : 'Courses you have created' }}">
        <a href="{{ route('courses.create') }}"
            class="btn btn-primary">
            + Create Course
        </a>
    </x-page-header>

    <div class="card">

        {{-- Workshop 5: live search (JavaScript below sends it to /courses/search) --}}
        <div class="form-group search-box">
            <label for="course-search" class="form-label">Search Courses</label>
            <input
                type="search"
                id="course-search"
                class="form-control"
                placeholder="Search by course name..."
                autocomplete="off">
        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Credits</th>

                        {{-- Owner column: admins only --}}
                        @if($isAdmin)
                        <th>Owner</th>
                        @endif

                        <th>Actions</th>
                    </tr>
                </thead>

                {{-- The search results replace the rows inside this tbody --}}
                <tbody id="course-results" data-show-owner="{{ $isAdmin ? '1' : '0' }}">

                    @forelse($courses as $course)

                    <tr>
                        <td>{{ $course->id }}</td>

                        <td>
                            <strong>{{ $course->code }}</strong>
                        </td>

                        <td>{{ $course->name }}</td>

                        <td>{{ $course->credits }}</td>

                        @if($isAdmin)
                        <td>{{ $course->user?->name ?? 'No owner' }}</td>
                        @endif

                        <td>
                            <div class="actions">

                                {{-- Only show buttons the manage-course gate allows --}}
                                @can('manage-course', $course)

                                <a href="{{ route('courses.show', $course) }}"
                                    class="btn btn-outline">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course) }}"
                                    class="btn btn-secondary">
                                    Edit
                                </a>

                                <x-delete-form
                                    :action="route('courses.destroy', $course)"
                                    confirm="Delete this course?" />

                                @endcan

                            </div>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="{{ $isAdmin ? 6 : 5 }}">
                            <div class="empty-state">
                                <h3>No courses found</h3>
                                <p>Create your first course to get started.</p>
                            </div>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <script>
        // ------------------------------------------------------------------
        // Workshop 5: course search with the Fetch API
        // ------------------------------------------------------------------
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        // The admin's table has an extra Owner column
        const showOwner = courseResults.dataset.showOwner === '1';
        const columnCount = showOwner ? 6 : 5;

        let searchTimeout;           // used for debouncing
        let courseController = null; // AbortController of the request in progress

        async function searchCourses(search) {
            // Abort the previous request, so an older (slower) response
            // can never overwrite the results of a newer search
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            // Build URLSearchParams with the search term
            const params = new URLSearchParams({ search: search.trim() });

            try {
                // Send a fetch request to the /courses/search route
                const response = await fetch(`{{ route('courses.search') }}?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal,
                });

                // fetch() does not throw for error status codes (401, 500...),
                // so check the status ourselves
                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }

                const courses = await response.json();

                // Update the table with the returned data
                if (courses.length === 0) {
                    courseResults.innerHTML = messageRow(
                        'No courses found',
                        search.trim() !== ''
                            ? `No course name matches "${escapeHtml(search.trim())}".`
                            : 'Create your first course to get started.'
                    );
                    return;
                }

                // Use buildTableRow to build a <tr> for each course returned
                courseResults.innerHTML = courses.map(buildTableRow).join('');

            } catch (error) {
                // A cancelled request is expected: a newer search replaced it
                if (error.name === 'AbortError') {
                    return;
                }

                // Network failure or server error
                console.error('Course search failed:', error);
                courseResults.innerHTML = messageRow(
                    'Could not load courses',
                    'Something went wrong. Please check your connection and try again.',
                    true
                );
            }
        }

        // Debouncing: wait until the user stops typing for 300 ms,
        // then send ONE request instead of one per keystroke
        searchInput.addEventListener('input', function () {
            // Clear the previous timeout
            clearTimeout(searchTimeout);

            // Create a new timeout and keep it in searchTimeout so it can be cleared later
            searchTimeout = setTimeout(function () {
                searchCourses(searchInput.value);
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            // Every course the server returns can be managed by this user
            // (their own course, or any course for the admin), so all buttons are shown
            return `
                <tr>
                    <td>${course.id}</td>
                    <td><strong>${escapeHtml(course.code)}</strong></td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${course.credits}</td>
                    ${showOwner ? `<td>${escapeHtml(course.owner)}</td>` : ''}
                    <td>
                        <div class="actions">
                            <a href="/courses/${course.id}" class="btn btn-outline">View</a>
                            <a href="/courses/${course.id}/edit" class="btn btn-secondary">Edit</a>
                            <form action="/courses/${course.id}" method="POST" class="inline-form"
                                onsubmit="return confirm('Delete this course?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        // A full-width row for "no results" and error messages
        function messageRow(title, text, isError = false) {
            return `
                <tr>
                    <td colspan="${columnCount}">
                        <div class="empty-state ${isError ? 'is-error' : ''}">
                            <h3>${title}</h3>
                            <p>${text}</p>
                        </div>
                    </td>
                </tr>
            `;
        }

        // Course names are typed by users, so escape them before
        // putting them into HTML (stops HTML/script injection)
        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }
    </script>

</x-layouts.app>
