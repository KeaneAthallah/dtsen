@props(['disabled' => false])

<textarea {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge([
    'class' =>
        'border-gray-300 focus:border-blue-500 focus:ring-blue-500 focus:ring-2 rounded-lg shadow-sm w-full transition duration-150 ease-in-out disabled:bg-gray-100 disabled:cursor-not-allowed',
]) !!}>{{ $slot }}</textarea>
