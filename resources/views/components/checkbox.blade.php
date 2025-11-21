@props(['checked' => false])

<input type="checkbox" {{ $checked ? 'checked' : '' }} {!! $attributes->merge([
    'class' =>
        'rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 focus:ring-2 transition duration-150 ease-in-out cursor-pointer',
]) !!}>
