<?php

namespace App\Modules\Module1_UP\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Module1_UP\Models\userModel;
use App\Modules\Module1_UP\Models\studentModel;
use App\Modules\Module1_UP\Models\lecturerModel;
use App\Modules\Module1_UP\Models\managerModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Auth\Events\Registered;

/**
 * UserController - Handles all UP (User Profile) module actions
 */
class UserController extends Controller
{
    /**
     * Show login form
     * IMPORTANT: This destroys any existing session to prevent back-button access
     */
    public function showLoginForm(Request $request)
    {
        // If user is already authenticated, log them out first
        // This prevents back-button access to authenticated pages
        if (Auth::check()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
        
        return view('Module1_UP.login');
    }

    /**
     * Handle login (supports Username or Email)
     */
    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Find user by Username or Email
        $user = userModel::findByUsernameOrEmail($request->login);

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'login' => 'The provided credentials do not match our records.',
            ])->withInput($request->only('login'));
        }

        // Check if user is pending
        if ($user->isPending()) {
            Auth::login($user, $request->boolean('remember'));
            return redirect()->route('pending');
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        // Check if password change required
        if ($user->mustChangePassword()) {
            return redirect()->route('change-password');
        }

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Show registration form
     */
    public function showRegisterForm()
    {
        return view('Module1_UP.register');
    }

    /**
     * Handle user registration
     */
    public function register(Request $request)
    {
        $rules = [
            'Username' => ['required', 'string', 'max:50', 'unique:users,Username'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'UserRole' => ['required', 'in:Student,Lecturer'],
        ];

        // Role-specific validation (matching Data Dictionary)
        if ($request->UserRole === 'Student') {
            $rules['MatricID'] = ['nullable', 'string', 'max:10', 'unique:students,MatricID'];
            $rules['Program'] = ['required', 'string', 'max:50'];
            $rules['Semester'] = ['required', 'integer', 'min:1', 'max:20'];
        } elseif ($request->UserRole === 'Lecturer') {
            $rules['StaffID'] = ['nullable', 'string', 'max:10', 'unique:lecturers,StaffID'];
            $rules['Expertise'] = ['nullable', 'string', 'max:100'];
            $rules['Role'] = ['nullable', 'string', 'max:20'];
        }

        $validated = $request->validate($rules);

        // Generate UserID
        $userID = userModel::generateUserID();

        // Create user (password is auto-hashed by the 'hashed' cast)
        $user = userModel::create([
            'UserID' => $userID,
            'Username' => $validated['Username'],
            'name' => $validated['Username'], // Keep Breeze's name field populated
            'email' => $validated['email'],
            'password' => $validated['password'],
            'UserRole' => $validated['UserRole'],
            'account_status' => 'Pending',
            'password_changed_at' => null, // Force password change after approval
        ]);

        // Create role-specific profile
        if ($validated['UserRole'] === 'Student') {
            studentModel::create([
                'MatricID' => $request->MatricID ?: studentModel::generateMatricID(),
                'UserID' => $userID,
                'Program' => $validated['Program'],
                'Semester' => $validated['Semester'],
            ]);
        } elseif ($validated['UserRole'] === 'Lecturer') {
            lecturerModel::create([
                'StaffID' => $request->StaffID ?: lecturerModel::generateStaffID(),
                'UserID' => $userID,
                'Expertise' => $validated['Expertise'],
                'Role' => $validated['Role'],
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('pending');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to login page (which will also destroy any session if back button is used)
        return redirect()->route('login');
    }

    /**
     * Show pending approval page
     */
    public function showPending()
    {
        return view('Module1_UP.pending');
    }

    /**
     * Show change password form (first login)
     */
    public function showChangePassword()
    {
        return view('Module1_UP.change_password');
    }

    /**
     * Handle password change
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        /** @var User $user */
        $user = Auth::user();
        
        // Password is auto-hashed by the 'hashed' cast
        $user->password = $request->password;
        $user->markPasswordChanged();
        $user->save();

        return redirect()->route('dashboard')
                        ->with('success', 'Password changed successfully!');
    }

    /**
     * Show user profile
     */
    public function showProfile()
    {
        /** @var User $user */
        $user = Auth::user();
        $roleProfile = null;

        // Load role-specific profile
        if ($user->isStudent()) {
            $roleProfile = studentModel::where('UserID', $user->UserID)->first();
        } elseif ($user->isLecturer()) {
            $roleProfile = lecturerModel::where('UserID', $user->UserID)->first();
        } elseif ($user->isManager()) {
            $roleProfile = managerModel::where('UserID', $user->UserID)->first();
        }

        return view('Module1_UP.profile', [
            'user' => $user,
            'roleProfile' => $roleProfile,
        ]);
    }

    /**
     * Show edit profile form
     */
    public function showEditProfile()
    {
        /** @var User $user */
        $user = Auth::user();
        $roleProfile = null;

        // Load role-specific profile
        if ($user->isStudent()) {
            $roleProfile = studentModel::where('UserID', $user->UserID)->first();
        } elseif ($user->isLecturer()) {
            $roleProfile = lecturerModel::where('UserID', $user->UserID)->first();
        } elseif ($user->isManager()) {
            $roleProfile = managerModel::where('UserID', $user->UserID)->first();
        }

        return view('Module1_UP.edit_profile', [
            'user' => $user,
            'roleProfile' => $roleProfile,
        ]);
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $rules = [
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ];

        // Role-specific validation
        if ($user->isStudent()) {
            $rules['Program'] = ['required', 'string', 'max:255'];
            $rules['Semester'] = ['required', 'string', 'max:50'];
        } elseif ($user->isLecturer()) {
            $rules['Expertise'] = ['required', 'string', 'max:255'];
            $rules['Role'] = ['required', 'string', 'max:255'];
        } elseif ($user->isManager()) {
            $rules['Department'] = ['required', 'string', 'max:255'];
        }

        $validated = $request->validate($rules);

        // Update user email
        $user->email = $validated['email'];
        $user->save();

        // Update role-specific profile
        if ($user->isStudent()) {
            studentModel::where('UserID', $user->UserID)->update([
                'Program' => $validated['Program'],
                'Semester' => $validated['Semester'],
            ]);
        } elseif ($user->isLecturer()) {
            lecturerModel::where('UserID', $user->UserID)->update([
                'Expertise' => $validated['Expertise'],
                'Role' => $validated['Role'],
            ]);
        } elseif ($user->isManager()) {
            managerModel::where('UserID', $user->UserID)->update([
                'Department' => $validated['Department'],
            ]);
        }

        return redirect()->route('profile.show')
                        ->with('success', 'Profile updated successfully!');
    }

    /**
     * Show pending users list (Manager only)
     */
    public function pendingUsers()
    {
        $pendingUsers = userModel::where('account_status', 'Pending')
                                 ->orderBy('created_at', 'desc')
                                 ->get();

        // Load role profiles for each user
        foreach ($pendingUsers as $user) {
            if ($user->isStudent()) {
                $user->roleProfile = studentModel::where('UserID', $user->UserID)->first();
            } elseif ($user->isLecturer()) {
                $user->roleProfile = lecturerModel::where('UserID', $user->UserID)->first();
            }
        }

        return view('Module1_UP.manager.pending_users', [
            'pendingUsers' => $pendingUsers,
        ]);
    }

    /**
     * Approve user account (Manager only)
     */
    public function approveUser(string $UserID)
    {
        $user = userModel::where('UserID', $UserID)->firstOrFail();
        
        $user->update([
            'account_status' => 'Active',
        ]);

        return redirect()->route('manager.pending-users')
                        ->with('success', "User {$user->Username} has been approved.");
    }
}
