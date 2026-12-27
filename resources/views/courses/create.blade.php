{{-- Workshop 6: the form sits in a white panel - full width on mobile, max-w-2xl on larger screens --}}
<x-layouts.app title="Create Course">

    <div class="mx-auto w-full max-w-2xl">

        <x-page-header
            title="Create Course"
            description="Add a new course - it will belong to you" />

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">

            <form action="{{ route('courses.store') }}" method="POST">

                @csrf

                @include('courses._form')

                {{-- Buttons: stacked and full width on mobile, side by side from sm: up --}}
                <div class="mt-2 flex flex-col gap-3 border-t border-gray-100 pt-5 sm:flex-row">
                    <x-button type="submit" class="w-full sm:w-auto">
                        Save Course
                    </x-button>

                    <x-button variant="secondary" :href="route('courses.index')" class="w-full sm:w-auto">
                        Cancel
                    </x-button>
                </div>

            </form>

        </div>

    </div>

</x-layouts.app>
