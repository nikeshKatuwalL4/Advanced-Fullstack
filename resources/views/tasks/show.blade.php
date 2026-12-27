{{-- Workshop 6: details in a white card - one column on mobile, two columns from md: up --}}
<x-layouts.app title="Task Details">

    <x-page-header
        title="Task Details"
        description="View information about this task">
        <x-button :href="route('tasks.edit', $task)">
            Edit Task
        </x-button>
    </x-page-header>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-4 py-4 sm:px-6">
            <h2 class="text-xl font-semibold text-gray-900">{{ $task->title }}</h2>
        </div>

        <dl class="grid grid-cols-1 gap-x-6 gap-y-5 px-4 py-5 sm:px-6 md:grid-cols-2">

            <div>
                <dt class="text-sm font-medium text-gray-500">Status</dt>
                <dd class="mt-1">
                    <span @class([
                        'inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium',
                        'bg-amber-100 text-amber-800' => $task->status === 'pending',
                        'bg-blue-100 text-blue-800' => $task->status === 'in_progress',
                        'bg-green-100 text-green-800' => $task->status === 'completed',
                    ])>
                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                    </span>
                </dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Due Date</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $task->due_date?->format('M d, Y') ?? 'Not set' }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Created At</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $task->created_at->format('M d, Y H:i') }}</dd>
            </div>

            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 text-base text-gray-900">{{ $task->description ?? 'No description provided.' }}</dd>
            </div>

        </dl>

        <div class="border-t border-gray-200 bg-gray-50 px-4 py-4 sm:px-6">
            <x-button variant="secondary" :href="route('tasks.index')" class="w-full sm:w-auto">
                Back to Tasks
            </x-button>
        </div>

    </div>

</x-layouts.app>
