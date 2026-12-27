{{-- Workshop 6: the form sits in a white panel - full width on mobile, max-w-2xl on larger screens --}}
<x-layouts.app title="Edit Task">

    <div class="mx-auto w-full max-w-2xl">

        <x-page-header
            title="Edit Task"
            description="Update the details of your task" />

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">

            <form action="{{ route('tasks.update', $task) }}" method="POST">

                @csrf
                @method('PUT')

                <x-form.input
                    label="Task Title"
                    name="title"
                    :value="$task->title" />

                <x-form.textarea
                    label="Description"
                    name="description"
                    :value="$task->description" />

                <x-form.select
                    label="Status"
                    name="status"
                    :options="['pending' => 'Pending', 'in_progress' => 'In Progress', 'completed' => 'Completed']"
                    :value="$task->status" />

                <x-form.input
                    label="Due Date"
                    name="due_date"
                    type="date"
                    :value="$task->due_date?->format('Y-m-d') ?? ''" />

                {{-- Buttons: stacked and full width on mobile, side by side from sm: up --}}
                <div class="mt-2 flex flex-col gap-3 border-t border-gray-100 pt-5 sm:flex-row">
                    <x-button type="submit" class="w-full sm:w-auto">
                        Update Task
                    </x-button>

                    <x-button variant="secondary" :href="route('tasks.index')" class="w-full sm:w-auto">
                        Cancel
                    </x-button>
                </div>

            </form>

        </div>

    </div>

</x-layouts.app>
