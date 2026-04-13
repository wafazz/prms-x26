@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-yellow-400 text-start text-base font-medium text-yellow-400 bg-[#2a2f47] focus:outline-none focus:text-yellow-300 focus:bg-[#2a2f47] focus:border-yellow-500 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-400 hover:text-white hover:bg-[#2a2f47] hover:border-gray-500 focus:outline-none focus:text-white focus:bg-[#2a2f47] focus:border-gray-500 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
