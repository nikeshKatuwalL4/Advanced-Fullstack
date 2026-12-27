{{--
    Workshop 6: the form panel is centred. Full width on mobile (with the layout's
    side padding), limited to max-w-md on larger screens.
--}}
<x-layouts.app title="Log in">

    <div class="mx-auto w-full max-w-md py-4 sm:py-10">

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Log in</h1>
                <p class="mt-1 text-sm text-gray-500">Sign in to manage your courses and students</p>
            </div>

            <form action="{{ route('login') }}" method="POST">

                @csrf

                <x-form.input
                    label="Email"
                    name="email"
                    type="email" />

                <x-form.input
                    label="Password"
                    name="password"
                    type="password" />

                <x-button type="submit" class="mt-1 w-full">
                    Log in
                </x-button>

            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Don't have an account?
                <a href="{{ route('register') }}"
                    class="font-medium text-blue-600 hover:text-blue-700 hover:underline">
                    Create an account
                </a>
            </p>

        </div>

    </div>

</x-layouts.app>
