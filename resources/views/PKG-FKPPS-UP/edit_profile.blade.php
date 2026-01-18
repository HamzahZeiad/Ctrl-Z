<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-cream leading-tight">
            {{ __('Edit Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <!-- User Info Card -->
                <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-brand-dark mb-6">Account Information</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- User ID (readonly) -->
                            <div>
                                <x-input-label for="UserID" :value="__('User ID')" />
                                <x-text-input id="UserID" class="block mt-1 w-full bg-gray-100" type="text" :value="$user->UserID" disabled />
                                <p class="text-sm text-brand mt-1">Cannot be changed</p>
                            </div>

                            <!-- Username (readonly) -->
                            <div>
                                <x-input-label for="Username" :value="__('Username')" />
                                <x-text-input id="Username" class="block mt-1 w-full bg-gray-100" type="text" :value="$user->Username" disabled />
                                <p class="text-sm text-brand mt-1">Cannot be changed</p>
                            </div>

                            <!-- Email (editable) -->
                            <div class="md:col-span-2">
                                <x-input-label for="email" :value="__('Email')" />
                                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $user->email)" required />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Role-specific Info Card -->
                @if($roleProfile)
                    <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg mb-6">
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-brand-dark mb-6">
                                {{ $user->UserRole }} Information
                            </h3>

                            @if($user->isStudent())
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- MatricID (readonly) -->
                                    <div>
                                        <x-input-label for="MatricID" :value="__('Matric ID')" />
                                        <x-text-input id="MatricID" class="block mt-1 w-full bg-gray-100" type="text" :value="$roleProfile->MatricID" disabled />
                                        <p class="text-sm text-brand mt-1">Cannot be changed</p>
                                    </div>

                                    <!-- Program (editable) -->
                                    <div>
                                        <x-input-label for="Program" :value="__('Program')" />
                                        <x-text-input id="Program" class="block mt-1 w-full" type="text" name="Program" :value="old('Program', $roleProfile->Program)" required />
                                        <x-input-error :messages="$errors->get('Program')" class="mt-2" />
                                    </div>

                                    <!-- Semester (editable) -->
                                    <div>
                                        <x-input-label for="Semester" :value="__('Semester')" />
                                        <x-text-input id="Semester" class="block mt-1 w-full" type="number" name="Semester" :value="old('Semester', $roleProfile->Semester)" required min="1" max="20" />
                                        <x-input-error :messages="$errors->get('Semester')" class="mt-2" />
                                    </div>
                                </div>
                            @elseif($user->isLecturer())
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- StaffID (readonly) -->
                                    <div>
                                        <x-input-label for="StaffID" :value="__('Staff ID')" />
                                        <x-text-input id="StaffID" class="block mt-1 w-full bg-gray-100" type="text" :value="$roleProfile->StaffID" disabled />
                                        <p class="text-sm text-brand mt-1">Cannot be changed</p>
                                    </div>

                                    <!-- Expertise (editable) -->
                                    <div>
                                        <x-input-label for="Expertise" :value="__('Expertise (optional)')" />
                                        <x-text-input id="Expertise" class="block mt-1 w-full" type="text" name="Expertise" :value="old('Expertise', $roleProfile->Expertise)" />
                                        <x-input-error :messages="$errors->get('Expertise')" class="mt-2" />
                                    </div>

                                    <!-- Role (editable) -->
                                    <div>
                                        <x-input-label for="Role" :value="__('Academic Role (optional)')" />
                                        <x-text-input id="Role" class="block mt-1 w-full" type="text" name="Role" :value="old('Role', $roleProfile->Role)" />
                                        <x-input-error :messages="$errors->get('Role')" class="mt-2" />
                                    </div>
                                </div>
                            @elseif($user->isManager())
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- ManagerID (readonly) -->
                                    <div>
                                        <x-input-label for="ManagerID" :value="__('Manager ID')" />
                                        <x-text-input id="ManagerID" class="block mt-1 w-full bg-gray-100" type="text" :value="$roleProfile->ManagerID" disabled />
                                        <p class="text-sm text-brand mt-1">Cannot be changed</p>
                                    </div>

                                    <!-- Department (editable) -->
                                    <div>
                                        <x-input-label for="Department" :value="__('Department')" />
                                        <x-text-input id="Department" class="block mt-1 w-full" type="text" name="Department" :value="old('Department', $roleProfile->Department)" required />
                                        <x-input-error :messages="$errors->get('Department')" class="mt-2" />
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Actions -->
                <div class="flex items-center justify-between">
                    <a href="{{ route('profile.show') }}" class="text-brand hover:text-brand-dark underline">
                        Cancel
                    </a>
                    <x-primary-button>
                        {{ __('Save Changes') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
