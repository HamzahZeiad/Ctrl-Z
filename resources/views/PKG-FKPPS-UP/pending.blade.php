<x-guest-layout>
    <div class="text-center">
        <div class="mb-6">
            <svg class="mx-auto h-16 w-16 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>

        <h2 class="text-2xl font-bold text-brand-dark mb-4">Account Pending Approval</h2>
        
        <p class="text-brand mb-6">
            Thank you for registering! Your account is currently pending approval from a manager.
        </p>

        <div class="bg-brand-light/20 rounded-lg p-4 mb-6">
            <p class="text-sm text-brand-dark">
                <strong>What happens next?</strong><br>
                A manager will review your registration and approve your account. 
                You will be able to access the system once approved.
            </p>
        </div>

        <div class="flex flex-col space-y-3">
            <p class="text-sm text-brand">
                Logged in as: <strong class="text-brand-dark">{{ Auth::user()->Username }}</strong>
            </p>
            <p class="text-sm text-brand">
                Email: <strong class="text-brand-dark">{{ Auth::user()->email }}</strong>
            </p>
            <p class="text-sm text-brand">
                Role: <strong class="text-brand-dark">{{ Auth::user()->UserRole }}</strong>
            </p>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-8">
            @csrf
            <x-primary-button class="w-full justify-center">
                {{ __('Logout') }}
            </x-primary-button>
        </form>
    </div>
</x-guest-layout>
