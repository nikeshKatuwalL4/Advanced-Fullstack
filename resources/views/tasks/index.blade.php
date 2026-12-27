<x-layouts.app title="All Tasks">

    <x-page-header
        title="All Tasks"
        description="Manage and track your tasks">
        <x-button :href="route('tasks.create')">
            + Create Task
        </x-button>
    </x-page-header>

    {{-- Workshop 6: the listing sits in a white panel, the table scrolls sideways on narrow screens --}}
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[600px] text-left text-sm">

                <thead class="border-b border-gray-200 bg-gray-50 text-xs font-semibold tracking-wide text-gray-500 uppercase">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap lg:px-6">Task</th>
                        <th class="px-4 py-3 whitespace-nowrap lg:px-6">Status</th>
                        <th class="px-4 py-3 whitespace-nowrap lg:px-6">Due Date</th>
                        <th class="px-4 py-3 whitespace-nowrap lg:px-6">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($tasks as $task)

                    <tr class="hover:bg-gray-50">
                        <td class="min-w-40 px-4 py-3 font-semibold text-gray-900 lg:px-6">
                            {{ $task->title }}
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap lg:px-6">
                            <span @class([
                                'inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium',
                                'bg-amber-100 text-amber-800' => $task->status === 'pending',
                                'bg-blue-100 text-blue-800' => $task->status === 'in_progress',
                                'bg-green-100 text-green-800' => $task->status === 'completed',
                            ])>
                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                            </span>
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap text-gray-700 lg:px-6">
                            {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap lg:px-6">
                            <div class="flex items-center gap-2">

                                <x-button variant="outline" size="sm" :href="route('tasks.show', $task)">
                                    View
                                </x-button>

                                <x-button variant="secondary" size="sm" :href="route('tasks.edit', $task)">
                                    Edit
                                </x-button>

                                <x-delete-form
                                    :action="route('tasks.destroy', $task)"
                                    confirm="Delete this task?"
                                    size="sm" />

                            </div>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="4" class="px-4 py-12 lg:px-6">
                            <div class="max-w-68 md:max-w-none md:text-center">
                                <p class="text-sm font-semibold text-gray-900">No tasks found</p>
                                <p class="mt-1 text-sm text-gray-500">Create your first task to get started.</p>
                            </div>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-layouts.app>
