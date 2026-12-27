{{--
    Label + input + validation error, in one reusable component.
    Usage: <x-form.input label="Email" name="email" type="email" :value="$student->email" />

    Workshop 6: label above the input, full-width input, blue focus ring,
    red border and red message when validation fails.
--}}
@props([
'label',
'name',
'type' => 'text',
'value' => ''
])

<div class="mb-5">

    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-gray-700">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->class([
            'block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:outline-none focus:ring-2',
            'border-gray-300 focus:border-blue-500 focus:ring-blue-500/30' => ! $errors->has($name),
            'border-red-500 focus:border-red-500 focus:ring-red-500/30' => $errors->has($name),
        ]) }}>

    @error($name)
    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror

</div>
