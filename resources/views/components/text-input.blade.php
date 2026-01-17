@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-brand-light focus:border-brand focus:ring-brand rounded-md shadow-sm bg-white text-brand-dark']) }}>
