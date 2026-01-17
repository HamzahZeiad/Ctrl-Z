<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Ctrl+Z') }} - FKPPS</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-brand-dark">
        <div class="min-h-screen flex flex-col">
            <!-- Navigation -->
            <header class="w-full py-6 px-6 lg:px-8">
                <nav class="max-w-7xl mx-auto flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl font-bold text-brand-cream">Ctrl+Z</span>
                        <span class="text-sm text-brand-light border-l border-brand-light pl-3">FKPPS</span>
                    </div>
                    <div class="flex items-center gap-4">
                        @auth
                            @if(auth()->user()->isPending())
                                {{-- Pending user --}}
                                <span class="px-4 py-2 bg-yellow-600 text-white rounded-lg text-sm font-medium">
                                    ⏳ Pending Approval
                                </span>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 text-brand-light hover:text-brand-cream transition duration-150 font-medium">
                                        Logout
                                    </button>
                                </form>
                            @else
                                {{-- Active user --}}
                                <a href="{{ route('dashboard') }}" class="px-4 py-2 text-brand-light hover:text-brand-cream transition duration-150 font-medium">
                                    Dashboard
                                </a>
                                <a href="{{ route('profile.show') }}" class="px-4 py-2 text-brand-light hover:text-brand-cream transition duration-150 font-medium">
                                    My Profile
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="px-5 py-2 bg-brand text-brand-cream rounded-lg font-medium hover:bg-brand-light hover:text-brand-dark transition duration-150">
                                        Logout
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="px-5 py-2 text-brand-light hover:text-brand-cream transition duration-150 font-medium">
                                Log in
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-5 py-2 bg-brand text-brand-cream rounded-lg font-medium hover:bg-brand-light hover:text-brand-dark transition duration-150">
                                    Register
                                </a>
                            @endif
                        @endauth
                    </div>
                </nav>
            </header>

            <!-- Hero Section -->
            <main class="flex-1 flex items-center justify-center px-6 lg:px-8 py-12">
                <div class="text-center max-w-4xl mx-auto">
                    @auth
                        @if(auth()->user()->isPending())
                            {{-- Pending Approval Notice --}}
                            <div class="bg-yellow-900/50 border border-yellow-600 rounded-xl p-8 mb-8">
                                <div class="w-16 h-16 bg-yellow-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h2 class="text-2xl font-bold text-yellow-400 mb-2">Account Pending Approval</h2>
                                <p class="text-yellow-200 mb-4">
                                    Your registration is being reviewed by the Postgraduate Manager. 
                                    You will receive full access once approved.
                                </p>
                                <p class="text-brand-light text-sm">
                                    This usually takes 1-2 business days. Please check back later.
                                </p>
                            </div>
                        @else
                            {{-- Welcome back for active users --}}
                            <h1 class="text-4xl lg:text-6xl font-bold text-brand-cream mb-6">
                                Welcome back, <span class="text-brand-light">{{ auth()->user()->Username }}</span>!
                            </h1>
                            <p class="text-xl text-brand-light mb-10">
                                Continue managing your postgraduate academic activities.
                            </p>
                            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                                <a href="{{ route('dashboard') }}" class="px-8 py-4 bg-brand-cream text-brand-dark rounded-lg font-semibold text-lg hover:bg-brand-light transition duration-150 shadow-lg">
                                    Go to Dashboard
                                </a>
                                <a href="{{ route('profile.show') }}" class="px-8 py-4 border-2 border-brand-light text-brand-light rounded-lg font-semibold text-lg hover:bg-brand hover:text-brand-cream transition duration-150">
                                    View Profile
                                </a>
                            </div>
                        @endif
                    @else
                        {{-- Guest view --}}
                        <h1 class="text-5xl lg:text-7xl font-bold text-brand-cream mb-4">
                            <span class="text-brand-light">Ctrl+Z</span>
                        </h1>
                        <p class="text-lg text-brand-light mb-2 uppercase tracking-wider">
                            Faculty of Computing & Meta-Technology
                        </p>
                        <h2 class="text-2xl lg:text-3xl font-semibold text-brand-cream mb-6">
                            Postgraduate Presentation Management System
                        </h2>
                        <p class="text-xl text-brand-light mb-10 max-w-2xl mx-auto">
                            Streamline your postgraduate journey — manage document submissions, 
                            schedule presentation sessions, and coordinate with supervisors and examiners, 
                            all in one platform.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <a href="{{ route('register') }}" class="px-8 py-4 bg-brand-cream text-brand-dark rounded-lg font-semibold text-lg hover:bg-brand-light transition duration-150 shadow-lg">
                                Create Account
                            </a>
                            <a href="{{ route('login') }}" class="px-8 py-4 border-2 border-brand-light text-brand-light rounded-lg font-semibold text-lg hover:bg-brand hover:text-brand-cream transition duration-150">
                                Sign In
                            </a>
                        </div>
                    @endauth
                </div>
            </main>

            @guest
            <!-- How It Works Section -->
            <section class="py-16 px-6 lg:px-8 bg-brand">
                <div class="max-w-7xl mx-auto">
                    <h2 class="text-3xl font-bold text-brand-cream text-center mb-12">How It Works</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-brand-cream text-brand-dark rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                                1
                            </div>
                            <h3 class="text-xl font-semibold text-brand-cream mb-2">Register & Create Profile</h3>
                            <p class="text-brand-light">
                                Sign up as a Student or Lecturer. Your account will be verified by the Postgraduate Manager.
                            </p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-brand-cream text-brand-dark rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                                2
                            </div>
                            <h3 class="text-xl font-semibold text-brand-cream mb-2">Submit & Manage Documents</h3>
                            <p class="text-brand-light">
                                Upload proposals, reports, and thesis documents. Track submission status in real-time.
                            </p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-brand-cream text-brand-dark rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                                3
                            </div>
                            <h3 class="text-xl font-semibold text-brand-cream mb-2">Schedule & Present</h3>
                            <p class="text-brand-light">
                                Manager schedules sessions, assigns panel members, and coordinates venue booking.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features Section -->
            <section id="features" class="py-20 px-6 lg:px-8 bg-brand-cream">
                <div class="max-w-7xl mx-auto">
                    <h2 class="text-3xl font-bold text-brand-dark text-center mb-4">System Features</h2>
                    <p class="text-brand text-center mb-12 max-w-2xl mx-auto">
                        Designed specifically for postgraduate academic workflows at FKPPS
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- Feature 1: Role-based Access -->
                        <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-brand-dark">
                            <div class="w-12 h-12 bg-brand-dark rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-brand-cream" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-brand-dark mb-2">Role-Based Access</h3>
                            <p class="text-brand text-sm">
                                Separate portals for Students, Lecturers, and Postgraduate Managers with tailored features.
                            </p>
                        </div>

                        <!-- Feature 2: Document Management -->
                        <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-brand">
                            <div class="w-12 h-12 bg-brand rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-brand-cream" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-brand-dark mb-2">Document Management</h3>
                            <p class="text-brand text-sm">
                                Submit proposals, reports, and thesis. Track status: Pending, Approved, or Revision Requested.
                            </p>
                        </div>

                        <!-- Feature 3: Session Scheduling -->
                        <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-brand-light">
                            <div class="w-12 h-12 bg-brand-light rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-brand-dark mb-2">Session Scheduling</h3>
                            <p class="text-brand text-sm">
                                Coordinate presentation dates, times, and venues. Automatic conflict detection.
                            </p>
                        </div>

                        <!-- Feature 4: Panel Assignment -->
                        <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-brand-dark">
                            <div class="w-12 h-12 bg-brand-dark rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-brand-cream" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-brand-dark mb-2">Panel Assignment</h3>
                            <p class="text-brand text-sm">
                                Assign chairpersons, examiners, and supervisors to presentation panels efficiently.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Roles Section -->
            <section class="py-16 px-6 lg:px-8 bg-brand-dark">
                <div class="max-w-7xl mx-auto">
                    <h2 class="text-3xl font-bold text-brand-cream text-center mb-12">Who Uses This System?</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="bg-brand/30 p-8 rounded-xl border border-brand">
                            <div class="w-14 h-14 bg-brand-light rounded-full flex items-center justify-center mb-4">
                                <svg class="w-7 h-7 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-brand-cream mb-2">Postgraduate Students</h3>
                            <p class="text-brand-light text-sm">
                                Submit documents, view scheduled presentations, check approval status, and manage your academic profile.
                            </p>
                        </div>
                        <div class="bg-brand/30 p-8 rounded-xl border border-brand">
                            <div class="w-14 h-14 bg-brand-light rounded-full flex items-center justify-center mb-4">
                                <svg class="w-7 h-7 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-brand-cream mb-2">Lecturers</h3>
                            <p class="text-brand-light text-sm">
                                View assigned panel duties, access student documents, and manage your availability for sessions.
                            </p>
                        </div>
                        <div class="bg-brand/30 p-8 rounded-xl border border-brand">
                            <div class="w-14 h-14 bg-brand-light rounded-full flex items-center justify-center mb-4">
                                <svg class="w-7 h-7 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-brand-cream mb-2">Postgraduate Manager</h3>
                            <p class="text-brand-light text-sm">
                                Approve registrations, schedule sessions, assign panels, manage venues, and oversee all activities.
                            </p>
                        </div>
                    </div>
                </div>
            </section>
            @endguest

            <!-- Footer -->
            <footer class="py-8 px-6 lg:px-8 bg-brand-dark border-t border-brand">
                <div class="max-w-7xl mx-auto text-center">
                    <p class="text-brand-light text-sm">
                        &copy; {{ date('Y') }} Ctrl+Z — FKPPS Postgraduate Presentation Management System
                    </p>
                    <p class="text-brand text-xs mt-2">
                        Faculty of Computing & Meta-Technology
                    </p>
                </div>
            </footer>
        </div>
    </body>
</html>
