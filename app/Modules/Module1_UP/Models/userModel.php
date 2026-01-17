<?php

namespace App\Modules\Module1_UP\Models;

use App\Models\User;

/**
 * userModel - Thin wrapper around the Breeze User model
 * 
 * This class extends the base User model to maintain SDD naming conventions
 * while keeping Breeze authentication functionality intact.
 */
class userModel extends User
{
    /**
     * The table associated with the model.
     */
    protected $table = 'users';

    /**
     * Get role-specific profile data
     */
    public function getRoleProfile()
    {
        return match($this->UserRole) {
            'Student' => $this->student,
            'Lecturer' => $this->lecturer,
            'Manager' => $this->manager,
            default => null,
        };
    }

    /**
     * Get all pending users (for manager approval)
     */
    public static function getPendingUsers()
    {
        return self::where('account_status', 'Pending')
                   ->orderBy('created_at', 'desc')
                   ->get();
    }

    /**
     * Approve user account
     */
    public function approve(): bool
    {
        $this->account_status = 'Active';
        return $this->save();
    }

    /**
     * Find user by Username or Email for login
     */
    public static function findByUsernameOrEmail(string $login)
    {
        return self::where('Username', $login)
                   ->orWhere('email', $login)
                   ->first();
    }

    /**
     * Mark password as changed
     */
    public function markPasswordChanged(): void
    {
        $this->password_changed_at = now();
    }
}
