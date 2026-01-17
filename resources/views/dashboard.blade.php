<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-cream leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Card -->
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg mb-6">
                <div class="p-8 text-center">
                    <h1 class="text-4xl font-bold text-brand-dark mb-4">Hello! 👋</h1>
                    <p class="text-lg text-brand">Welcome to your dashboard</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-brand-dark overflow-hidden shadow-lg sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-brand-light uppercase tracking-wide">Date</h3>
                    <p class="text-2xl font-bold text-brand-cream mt-2">{{ date('M d, Y') }}</p>
                </div>
                <div class="bg-brand overflow-hidden shadow-lg sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-brand-cream uppercase tracking-wide">Time</h3>
                    <p class="text-2xl font-bold text-white mt-2">{{ date('H:i') }}</p>
                </div>
                <div class="bg-brand-light overflow-hidden shadow-lg sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-brand-dark uppercase tracking-wide">Status</h3>
                    <p class="text-2xl font-bold text-brand-dark mt-2">Active</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
