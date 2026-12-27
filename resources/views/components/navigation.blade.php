{{--
    Workshop 6: navigation bar styled with Tailwind CSS.
    Mobile: the brand, the links and the user area are stacked (flex-col).
    Medium screens and up (md:): everything sits in one horizontal row.
    The @auth / @guest logic, the routes and the routeIs() checks are unchanged.
--}}
@php
    // Shared look for every navigation link and the logout button
    $navItem = 'inline-flex items-center rounded-md px-3 py-2 text-sm font-medium transition-colors';
    $navIdle = 'text-gray-300 hover:bg-gray-800 hover:text-white';
    $navActive = 'bg-gray-700 text-white';
@endphp

<header class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:gap-8 lg:px-8">

        {{-- Brand --}}
        <a href="{{ url('/') }}" class="flex flex-col leading-tight">
            <span class="text-lg font-bold tracking-tight">Training Institute</span>
            <span class="text-xs text-gray-400">Management System</span>
        </a>

        <nav class="flex flex-col gap-3 md:flex-1 md:flex-row md:items-center md:justify-between">

            {{-- Logged-in users --}}
            @auth
            <div class="flex flex-wrap items-center gap-1">
                <a href="{{ route('courses.index') }}"
                    class="{{ $navItem }} {{ request()->routeIs('courses.*') ? $navActive : $navIdle }}"
                    @if(request()->routeIs('courses.*')) aria-current="page" @endif>
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                    class="{{ $navItem }} {{ request()->routeIs('students.*') ? $navActive : $navIdle }}"
                    @if(request()->routeIs('students.*')) aria-current="page" @endif>
                    Students
                </a>
            </div>

            <div class="flex items-center justify-between gap-3 border-t border-gray-800 pt-3 md:border-0 md:pt-0">
                <div class="flex min-w-0 items-center gap-2">
                    <span class="truncate text-sm font-medium">{{ auth()->user()->name }}</span>
                    <span @class([
                        'shrink-0 rounded-full px-2 py-0.5 text-xs font-medium',
                        'bg-purple-100 text-purple-800' => auth()->user()->role === 'admin',
                        'bg-sky-100 text-sky-800' => auth()->user()->role !== 'admin',
                    ])>
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </div>

                {{-- Logout must be a POST form (with @csrf), not a link --}}
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="{{ $navItem }} {{ $navIdle }} cursor-pointer border border-gray-700">
                        Log out
                    </button>
                </form>
            </div>
            @endauth

            {{-- Visitors who are not logged in --}}
            @guest
            <div class="flex flex-wrap items-center gap-1 md:ml-auto">
                <a href="{{ route('register') }}"
                    class="{{ $navItem }} {{ request()->routeIs('register') ? $navActive : $navIdle }}"
                    @if(request()->routeIs('register')) aria-current="page" @endif>
                    Register
                </a>

                <a href="{{ route('login') }}"
                    class="{{ $navItem }} {{ request()->routeIs('login') ? $navActive : $navIdle }}"
                    @if(request()->routeIs('login')) aria-current="page" @endif>
                    Login
                </a>
            </div>
            @endguest
        </nav>

    </div>
</header>
