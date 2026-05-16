@props(['active' => false])

<a
    {{ $attributes }}
    class="{{ $active
        ? 'bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold'
        : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 px-4 py-2 rounded-lg text-sm font-semibold' }}"
>
    {{ $slot }}
</a>