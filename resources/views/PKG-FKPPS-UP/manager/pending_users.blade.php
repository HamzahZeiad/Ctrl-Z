<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-cream leading-tight">
            {{ __('Pending User Approvals') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-brand-dark mb-6">
                        Users Awaiting Approval
                        <span class="text-lg font-normal text-brand">({{ $pendingUsers->count() }} pending)</span>
                    </h3>

                    @if($pendingUsers->isEmpty())
                        <div class="text-center py-12">
                            <svg class="mx-auto h-16 w-16 text-brand-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-brand mt-4">No pending users at this time.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-brand-light">
                                <thead class="bg-brand-cream">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-brand-dark uppercase tracking-wider">User</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-brand-dark uppercase tracking-wider">Role</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-brand-dark uppercase tracking-wider">Details</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-brand-dark uppercase tracking-wider">Registered</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-brand-dark uppercase tracking-wider">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-brand-light/50">
                                    @foreach($pendingUsers as $pendingUser)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div>
                                                        <div class="text-sm font-medium text-brand-dark">{{ $pendingUser->Username }}</div>
                                                        <div class="text-sm text-brand">{{ $pendingUser->email }}</div>
                                                        <div class="text-xs text-brand-light">{{ $pendingUser->UserID }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                                    {{ $pendingUser->UserRole === 'Lecturer' ? 'bg-brand text-white' : 'bg-brand-light text-brand-dark' }}">
                                                    {{ $pendingUser->UserRole }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-brand-dark">
                                                @if($pendingUser->roleProfile)
                                                    @if($pendingUser->isStudent())
                                                        <div><strong>Matric:</strong> {{ $pendingUser->roleProfile->MatricID }}</div>
                                                        <div><strong>Program:</strong> {{ $pendingUser->roleProfile->Program }}</div>
                                                        <div><strong>Semester:</strong> {{ $pendingUser->roleProfile->Semester }}</div>
                                                    @elseif($pendingUser->isLecturer())
                                                        <div><strong>Staff ID:</strong> {{ $pendingUser->roleProfile->StaffID }}</div>
                                                        <div><strong>Expertise:</strong> {{ $pendingUser->roleProfile->Expertise ?? 'Not specified' }}</div>
                                                        <div><strong>Role:</strong> {{ $pendingUser->roleProfile->Role ?? 'Not specified' }}</div>
                                                    @endif
                                                @else
                                                    <span class="text-brand">No additional info</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-brand">
                                                {{ $pendingUser->created_at->format('M d, Y') }}
                                                <br>
                                                <span class="text-xs">{{ $pendingUser->created_at->diffForHumans() }}</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <form method="POST" action="{{ route('manager.approve', $pendingUser->UserID) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition duration-150"
                                                            onclick="return confirm('Approve user {{ $pendingUser->Username }}?')">
                                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                        Approve
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
