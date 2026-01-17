<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-brand-dark border border-transparent rounded-md font-semibold text-xs text-brand-cream uppercase tracking-widest hover:bg-brand focus:bg-brand active:bg-brand-dark focus:outline-none focus:ring-2 focus:ring-brand-light focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
