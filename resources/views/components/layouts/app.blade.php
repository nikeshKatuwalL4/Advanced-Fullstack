{{--
    The one page shell every page uses:
    <x-layouts.app title="Courses"> ...page content... </x-layouts.app>

    Workshop 6: styled with Tailwind CSS (mobile first).
    - min-h-screen + flex flex-col  -> the page is at least as tall as the screen
    - flex-1 on <main>              -> the content grows, so the footer stays at the bottom
    - px-4 on mobile, more padding and a max width on bigger screens
--}}
@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Workshop 5: CSRF token for the delete forms that JavaScript builds --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} | Training Institute</title>

    {{-- Workshop 6: load the Tailwind CSS and JavaScript entry points through Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-gray-50 text-gray-900 antialiased">

    {{-- Navigation bar (one file, shown on every page) --}}
    <x-navigation />

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:px-6 md:py-8 lg:px-8">

        {{-- Flash messages, written once here instead of on every page --}}
        <x-alert />
        <x-alert type="error" />

        {{ $slot }}

    </main>

    {{-- Footer (one file, shown on every page) --}}
    <x-footer />

</body>

</html>
