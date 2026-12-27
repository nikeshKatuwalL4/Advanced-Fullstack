{{--
    Reusable delete button.
    Usage: <x-delete-form :action="route('students.destroy', $student)" />
           <x-delete-form :action="..." size="sm" />   (smaller, for table rows)
--}}
@props([
'action',
'label' => 'Delete',
'confirm' => 'Are you sure you want to delete this record?',
'size' => 'md',
])

<form action="{{ $action }}"
    method="POST"
    class="inline-flex"
    onsubmit="return confirm('{{ $confirm }}')">

    @csrf
    @method('DELETE')

    <x-button type="submit" variant="danger" :size="$size" {{ $attributes }}>
        {{ $label }}
    </x-button>

</form>
