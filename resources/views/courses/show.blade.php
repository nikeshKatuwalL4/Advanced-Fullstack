{{-- Workshop 6: details in a white card - one column on mobile, two columns from md: up --}}
<x-layouts.app title="Course Details">

    <x-page-header
        title="Course Details"
        description="View information about this course">
        <x-button :href="route('courses.edit', $course)">
            Edit Course
        </x-button>
    </x-page-header>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-4 py-4 sm:px-6">
            <p class="text-sm font-medium text-blue-600">{{ $course->code }}</p>
            <h2 class="mt-1 text-xl font-semibold text-gray-900">{{ $course->name }}</h2>
        </div>

        <dl class="grid grid-cols-1 gap-x-6 gap-y-5 px-4 py-5 sm:px-6 md:grid-cols-2">

            <div>
                <dt class="text-sm font-medium text-gray-500">ID</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->id }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Credits</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->credits }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Owner</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->user?->name ?? 'No owner' }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Created At</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->created_at->format('M d, Y H:i') }}</dd>
            </div>

            {{-- The description can be long, so it uses the full width --}}
            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 text-base text-gray-900">{{ $course->description ?? 'No description provided.' }}</dd>
            </div>

        </dl>

        <div class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50 px-4 py-4 sm:flex-row sm:justify-between sm:px-6">

            <x-button variant="secondary" :href="route('courses.index')">
                Back to Courses
            </x-button>

            <x-delete-form
                :action="route('courses.destroy', $course)"
                confirm="Delete this course?"
                class="w-full sm:w-auto" />

        </div>

    </div>

</x-layouts.app>
