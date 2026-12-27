@php($isAdmin = auth()->user()->isAdmin())

<x-layouts.app title="Courses">

    <x-page-header
        title="{{ $isAdmin ? 'All Courses' : 'My Courses' }}"
        description="{{ $isAdmin ? 'As admin you can see and manage every course' : 'Courses you have created' }}">
        <x-button :href="route('courses.create')">
            + Create Course
        </x-button>
    </x-page-header>

    {{-- Workshop 6: the listing sits in a white panel --}}
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">

        {{-- Workshop 5: live search (JavaScript below sends it to /courses/search) --}}
        <div class="border-b border-gray-200 p-4 lg:px-6">
            <label for="course-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search Courses</label>
            <input
                type="search"
                id="course-search"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 sm:max-w-sm"
                placeholder="Search by course name..."
                autocomplete="off">
        </div>

        {{-- Workshop 6: on narrow screens the table scrolls sideways instead of squashing --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[640px] text-left text-sm">

                <thead class="border-b border-gray-200 bg-gray-50 text-xs font-semibold tracking-wide text-gray-500 uppercase">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap lg:px-6">ID</th>
                        <th class="px-4 py-3 whitespace-nowrap lg:px-6">Code</th>
                        <th class="px-4 py-3 whitespace-nowrap lg:px-6">Name</th>
                        <th class="px-4 py-3 whitespace-nowrap lg:px-6">Credits</th>

                        {{-- Owner column: admins only --}}
                        @if($isAdmin)
                        <th class="px-4 py-3 whitespace-nowrap lg:px-6">Owner</th>
                        @endif

                        <th class="px-4 py-3 whitespace-nowrap lg:px-6">Actions</th>
                    </tr>
                </thead>

                {{-- The search results replace the rows inside this tbody --}}
                <tbody id="course-results" data-show-owner="{{ $isAdmin ? '1' : '0' }}" class="divide-y divide-gray-200">

                    @forelse($courses as $course)

                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 whitespace-nowrap text-gray-500 lg:px-6">{{ $course->id }}</td>

                        <td class="px-4 py-3 font-semibold whitespace-nowrap text-gray-900 lg:px-6">
                            {{ $course->code }}
                        </td>

                        <td class="min-w-36 px-4 py-3 text-gray-700 lg:px-6">{{ $course->name }}</td>

                        <td class="px-4 py-3 whitespace-nowrap text-gray-700 lg:px-6">{{ $course->credits }}</td>

                        @if($isAdmin)
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700 lg:px-6">{{ $course->user?->name ?? 'No owner' }}</td>
                        @endif

                        <td class="px-4 py-3 whitespace-nowrap lg:px-6">
                            <div class="flex items-center gap-2">

                                {{-- Only show buttons the manage-course gate allows --}}
                                @can('manage-course', $course)

                                <x-button variant="outline" size="sm" :href="route('courses.show', $course)">
                                    View
                                </x-button>

                                <x-button variant="secondary" size="sm" :href="route('courses.edit', $course)">
                                    Edit
                                </x-button>

                                <x-delete-form
                                    :action="route('courses.destroy', $course)"
                                    confirm="Delete this course?"
                                    size="sm" />

                                @endcan

                            </div>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="{{ $isAdmin ? 6 : 5 }}" class="px-4 py-12 lg:px-6">
                            <div class="max-w-68 md:max-w-none md:text-center">
                                <p class="text-sm font-semibold text-gray-900">No courses found</p>
                                <p class="mt-1 text-sm text-gray-500">Create your first course to get started.</p>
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

        // Workshop 6: Tailwind classes for the rows JavaScript builds.
        // They match the small buttons of the button component and the Blade rows above, so both look the same.
        const CELL = 'px-4 py-3 whitespace-nowrap lg:px-6';
        const BUTTON_SM = 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-md font-medium whitespace-nowrap transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 px-3 py-1.5 text-sm';
        const BUTTON_OUTLINE = `${BUTTON_SM} border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 focus-visible:ring-gray-400`;
        const BUTTON_SECONDARY = `${BUTTON_SM} border border-gray-300 bg-gray-100 text-gray-800 hover:bg-gray-200 focus-visible:ring-gray-400`;
        const BUTTON_DANGER = `${BUTTON_SM} border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 focus-visible:ring-red-500`;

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
                <tr class="hover:bg-gray-50">
                    <td class="${CELL} text-gray-500">${course.id}</td>
                    <td class="${CELL} font-semibold text-gray-900">${escapeHtml(course.code)}</td>
                    <td class="min-w-36 px-4 py-3 text-gray-700 lg:px-6">${escapeHtml(course.name)}</td>
                    <td class="${CELL} text-gray-700">${course.credits}</td>
                    ${showOwner ? `<td class="${CELL} text-gray-700">${escapeHtml(course.owner)}</td>` : ''}
                    <td class="${CELL}">
                        <div class="flex items-center gap-2">
                            <a href="/courses/${course.id}" class="${BUTTON_OUTLINE}">View</a>
                            <a href="/courses/${course.id}/edit" class="${BUTTON_SECONDARY}">Edit</a>
                            <form action="/courses/${course.id}" method="POST" class="inline-flex"
                                onsubmit="return confirm('Delete this course?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="${BUTTON_DANGER}">Delete</button>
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
                    <td colspan="${columnCount}" class="px-4 py-12 lg:px-6">
                        <div class="max-w-68 md:max-w-none md:text-center">
                            <p class="text-sm font-semibold ${isError ? 'text-red-600' : 'text-gray-900'}">${title}</p>
                            <p class="mt-1 text-sm text-gray-500">${text}</p>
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
