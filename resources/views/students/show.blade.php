{{-- Workshop 6: details in a white card - one column on mobile, two columns from md: up --}}
<x-layouts.app title="Student Details">

    <x-page-header
        title="Student Details"
        description="View information about this student">
        <x-button :href="route('students.edit', $student)">
            Edit Student
        </x-button>
    </x-page-header>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-4 py-4 sm:px-6">
            <p class="text-sm font-medium text-blue-600">Student #{{ $student->id }}</p>
            <h2 class="mt-1 text-xl font-semibold text-gray-900">{{ $student->name }}</h2>
        </div>

        <dl class="grid grid-cols-1 gap-x-6 gap-y-5 px-4 py-5 sm:px-6 md:grid-cols-2">

            <div>
                <dt class="text-sm font-medium text-gray-500">ID</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->id }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Email</dt>
                <dd class="mt-1 text-base font-semibold break-words text-gray-900">{{ $student->email }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Phone</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->phone }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not set' }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Age</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
            </div>

            {{-- The address can be long, so it uses the full width --}}
            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Address</dt>
                <dd class="mt-1 text-base text-gray-900">{{ $student->address ?? 'No address provided.' }}</dd>
            </div>

        </dl>

        <div class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50 px-4 py-4 sm:flex-row sm:justify-between sm:px-6">

            <x-button variant="secondary" :href="route('students.index')">
                Back to Students
            </x-button>

            <x-delete-form
                :action="route('students.destroy', $student)"
                confirm="Delete this student?"
                class="w-full sm:w-auto" />

        </div>

    </div>

</x-layouts.app>
