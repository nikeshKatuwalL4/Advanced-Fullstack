{{--
    Workshop 6: label + select + validation error, in one reusable component
    (same look as <x-form.input>).
    Usage: <x-form.select label="Status" name="status" :options="['pending' => 'Pending']" :value="$task->status" />
--}}
@props([
'label',
'name',
'options' => [],
'value' => ''
])

<div class="mb-5">

    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-gray-700">
        {{ $label }}
    </label>

    <select
        name="{{ $name }}"
        id="{{ $name }}"
        {{ $attributes->class([
            'block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:outline-none focus:ring-2',
            'border-gray-300 focus:border-blue-500 focus:ring-blue-500/30' => ! $errors->has($name),
            'border-red-500 focus:border-red-500 focus:ring-red-500/30' => $errors->has($name),
        ]) }}>

        @foreach($options as $optionValue => $optionLabel)
        <option value="{{ $optionValue }}" @selected((string) old($name, $value) === (string) $optionValue)>
            {{ $optionLabel }}
        </option>
        @endforeach

    </select>

    @error($name)
    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror

</div>
