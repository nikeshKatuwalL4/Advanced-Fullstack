{{--
    Flash message component.
    Reads the message from the session itself, so it is placed ONCE in the
    layout instead of being repeated on every page.

    Usage: <x-alert />               shows session('success') in green
           <x-alert type="error" />  shows session('error') in red

    Workshop 6: styled with Tailwind (padding, rounded corners, subtle border).
--}}
@props(['type' => 'success'])

@if(session($type))
<div role="alert" @class([
    'mb-6 rounded-lg border px-4 py-3 text-sm',
    'border-green-200 bg-green-50 text-green-800' => $type === 'success',
    'border-red-200 bg-red-50 text-red-800' => $type !== 'success',
])>
    {{ session($type) }}
</div>
@endif
