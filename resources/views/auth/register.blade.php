{{--
    Workshop 6: the form panel is centred. Full width on mobile (with the layout's
    side padding), limited to max-w-md on larger screens.
--}}
<x-layouts.app title="Register">

    <div class="mx-auto w-full max-w-md py-4 sm:py-10">

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Create an account</h1>
                <p class="mt-1 text-sm text-gray-500">Register as a staff member of the training institute</p>
            </div>

            <form action="{{ route('register') }}" method="POST">

                @csrf

                <x-form.input
                    label="Name"
                    name="name" />

                <x-form.input
                    label="Email"
                    name="email"
                    type="email" />

                <x-form.input
                    label="Password"
                    name="password"
                    type="password" />

                <x-form.input
                    label="Confirm Password"
                    name="password_confirmation"
                    type="password" />

                <x-button type="submit" class="mt-1 w-full">
                    Register
                </x-button>

            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}"
                    class="font-medium text-blue-600 hover:text-blue-700 hover:underline">
                    Log in
                </a>
            </p>

        </div>

    </div>

</x-layouts.app>
