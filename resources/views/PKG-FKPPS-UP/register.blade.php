<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-brand-dark">Create Account</h2>
        <p class="text-brand mt-1">Join us today</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Username -->
        <div>
            <x-input-label for="Username" :value="__('Username')" />
            <x-text-input id="Username" class="block mt-1 w-full" type="text" name="Username" :value="old('Username')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('Username')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- User Role -->
        <div class="mt-4">
            <x-input-label for="UserRole" :value="__('I am a')" />
            <select id="UserRole" name="UserRole" class="block mt-1 w-full border-brand-light focus:border-brand focus:ring-brand rounded-md shadow-sm bg-white text-brand-dark" required onchange="toggleRoleFields()">
                <option value="">Select your role</option>
                <option value="Student" {{ old('UserRole') == 'Student' ? 'selected' : '' }}>Student</option>
                <option value="Lecturer" {{ old('UserRole') == 'Lecturer' ? 'selected' : '' }}>Lecturer</option>
            </select>
            <x-input-error :messages="$errors->get('UserRole')" class="mt-2" />
        </div>

        <!-- Student Fields -->
        <div id="studentFields" class="mt-4 p-4 bg-brand-light/20 rounded-lg {{ old('UserRole') == 'Student' ? '' : 'hidden' }}">
            <h3 class="font-semibold text-brand-dark mb-3">Student Information</h3>
            
            <div>
                <x-input-label for="MatricID" :value="__('Matric ID (optional - will be auto-generated)')" />
                <x-text-input id="MatricID" class="block mt-1 w-full" type="text" name="MatricID" :value="old('MatricID')" placeholder="e.g., S202500001" />
                <x-input-error :messages="$errors->get('MatricID')" class="mt-2" />
            </div>

            <div class="mt-3">
                <x-input-label for="Program" :value="__('Program')" />
                <x-text-input id="Program" class="block mt-1 w-full" type="text" name="Program" :value="old('Program')" placeholder="e.g., Bachelor of Computer Science" />
                <x-input-error :messages="$errors->get('Program')" class="mt-2" />
            </div>

            <div class="mt-3">
                <x-input-label for="Semester" :value="__('Current Semester')" />
                <x-text-input id="Semester" class="block mt-1 w-full" type="number" name="Semester" :value="old('Semester')" placeholder="e.g., 3" min="1" max="20" />
                <x-input-error :messages="$errors->get('Semester')" class="mt-2" />
            </div>
        </div>

        <!-- Lecturer Fields -->
        <div id="lecturerFields" class="mt-4 p-4 bg-brand-light/20 rounded-lg {{ old('UserRole') == 'Lecturer' ? '' : 'hidden' }}">
            <h3 class="font-semibold text-brand-dark mb-3">Lecturer Information</h3>
            
            <div>
                <x-input-label for="StaffID" :value="__('Staff ID (optional - will be auto-generated)')" />
                <x-text-input id="StaffID" class="block mt-1 w-full" type="text" name="StaffID" :value="old('StaffID')" placeholder="e.g., L000001" />
                <x-input-error :messages="$errors->get('StaffID')" class="mt-2" />
            </div>

            <div class="mt-3">
                <x-input-label for="Expertise" :value="__('Area of Expertise (optional)')" />
                <x-text-input id="Expertise" class="block mt-1 w-full" type="text" name="Expertise" :value="old('Expertise')" placeholder="e.g., Software Engineering" />
                <x-input-error :messages="$errors->get('Expertise')" class="mt-2" />
            </div>

            <div class="mt-3">
                <x-input-label for="Role" :value="__('Academic Role (optional)')" />
                <x-text-input id="Role" class="block mt-1 w-full" type="text" name="Role" :value="old('Role')" placeholder="e.g., Examiner, Lecturer" />
                <x-input-error :messages="$errors->get('Role')" class="mt-2" />
            </div>
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <x-primary-button class="w-full justify-center">
                {{ __('Register') }}
            </x-primary-button>
        </div>

        <div class="mt-6 text-center">
            <span class="text-sm text-brand">Already have an account?</span>
            <a href="{{ route('login') }}" class="text-sm text-brand-dark font-semibold hover:underline">
                Login here
            </a>
        </div>
    </form>

    <script>
        function toggleRoleFields() {
            const role = document.getElementById('UserRole').value;
            const studentFields = document.getElementById('studentFields');
            const lecturerFields = document.getElementById('lecturerFields');

            studentFields.classList.add('hidden');
            lecturerFields.classList.add('hidden');

            if (role === 'Student') {
                studentFields.classList.remove('hidden');
            } else if (role === 'Lecturer') {
                lecturerFields.classList.remove('hidden');
            }
        }
    </script>
</x-guest-layout>
