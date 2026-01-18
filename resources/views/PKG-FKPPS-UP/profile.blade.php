<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-cream leading-tight">
            {{ __('My Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <!-- User Info Card -->
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-2xl font-bold text-brand-dark">Account Information</h3>
                        <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-brand text-brand-cream rounded-lg font-medium hover:bg-brand-dark transition duration-150">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit Profile
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-sm font-medium text-brand">User ID</label>
                            <p class="text-lg text-brand-dark font-semibold">{{ $user->UserID }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-brand">Username</label>
                            <p class="text-lg text-brand-dark font-semibold">{{ $user->Username }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-brand">Email</label>
                            <p class="text-lg text-brand-dark">{{ $user->email }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-brand">Role</label>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                {{ $user->UserRole === 'Manager' ? 'bg-brand-dark text-brand-cream' : '' }}
                                {{ $user->UserRole === 'Lecturer' ? 'bg-brand text-white' : '' }}
                                {{ $user->UserRole === 'Student' ? 'bg-brand-light text-brand-dark' : '' }}">
                                {{ $user->UserRole }}
                            </span>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-brand">Account Status</label>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                {{ $user->account_status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $user->account_status }}
                            </span>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-brand">Member Since</label>
                            <p class="text-lg text-brand-dark">{{ $user->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role-specific Info Card -->
            @if($roleProfile)
                <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-brand-dark mb-6">
                            {{ $user->UserRole }} Information
                        </h3>

                        @if($user->isStudent())
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="text-sm font-medium text-brand">Matric ID</label>
                                    <p class="text-lg text-brand-dark font-semibold">{{ $roleProfile->MatricID }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-brand">Program</label>
                                    <p class="text-lg text-brand-dark">{{ $roleProfile->Program }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-brand">Semester</label>
                                    <p class="text-lg text-brand-dark">{{ $roleProfile->Semester }}</p>
                                </div>
                            </div>
                        @elseif($user->isLecturer())
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="text-sm font-medium text-brand">Staff ID</label>
                                    <p class="text-lg text-brand-dark font-semibold">{{ $roleProfile->StaffID }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-brand">Expertise</label>
                                    <p class="text-lg text-brand-dark">{{ $roleProfile->Expertise ?? 'Not specified' }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-brand">Academic Role</label>
                                    <p class="text-lg text-brand-dark">{{ $roleProfile->Role ?? 'Not specified' }}</p>
                                </div>
                            </div>
                        @elseif($user->isManager())
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="text-sm font-medium text-brand">Manager ID</label>
                                    <p class="text-lg text-brand-dark font-semibold">{{ $roleProfile->ManagerID }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-brand">Department</label>
                                    <p class="text-lg text-brand-dark">{{ $roleProfile->Department }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
