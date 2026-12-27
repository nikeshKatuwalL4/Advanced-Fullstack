{{--
    Page title + short description + optional action buttons (the slot).
    Workshop 6: stacked on mobile, title left / actions right from sm: up.
--}}
@props([
'title',
'description' => null
])

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div class="min-w-0">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">{{ $title }}</h1>

        @if($description)
        <p class="mt-1 text-sm text-gray-500">{{ $description }}</p>
        @endif
    </div>

    @if($slot->isNotEmpty())
    <div class="flex flex-wrap gap-2">
        {{ $slot }}
    </div>
    @endif
</div>
