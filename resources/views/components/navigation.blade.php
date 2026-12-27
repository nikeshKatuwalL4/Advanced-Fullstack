@php
$link = 'block rounded-md px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white';
@endphp

<aside class="w-full bg-gray-900 p-4 text-white md:w-64 md:shrink-0">
    <div class="mb-6 px-2 text-2xl font-bold tracking-wide">
        Task Manager
    </div>

    <nav class="space-y-1">
        @auth
        <a href="{{ route('tasks.index') }}" class="{{ $link }}">Tasks</a>
        <a href="{{ route('tasks.create') }}" class="{{ $link }}">Create Task</a>

        <div class="mt-6 border-t border-gray-700 px-2 pt-4">
            <p class="text-sm text-gray-400">Logged in as</p>
            <p class="mb-3 font-medium">{{ auth()->user()->name }}</p>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <x-button type="submit">Log out</x-button>
            </form>
        </div>
        @endauth

        @guest
        <a href="{{ route('login') }}" class="{{ $link }}">Log in</a>
        <a href="{{ route('register') }}" class="{{ $link }}">Register</a>
        @endguest
    </nav>
</aside>
