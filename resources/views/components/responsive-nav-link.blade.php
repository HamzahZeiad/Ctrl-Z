@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-brand-light text-start text-base font-medium text-brand-cream bg-brand focus:outline-none focus:text-brand-cream focus:bg-brand focus:border-brand-light transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-brand-light hover:text-brand-cream hover:bg-brand hover:border-brand-light focus:outline-none focus:text-brand-cream focus:bg-brand focus:border-brand-light transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
