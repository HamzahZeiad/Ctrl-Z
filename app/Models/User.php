<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'UserID',
        'Username',
        'UserRole',
        'account_status',
        'password_changed_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'password_changed_at' => 'datetime',
        ];
    }

    /**
     * Check if user account is active
     */
    public function isActive(): bool
    {
        return $this->account_status === 'Active';
    }

    /**
     * Check if user is pending approval
     */
    public function isPending(): bool
    {
        return $this->account_status === 'Pending';
    }

    /**
     * Check if user must change password
     */
    public function mustChangePassword(): bool
    {
        return is_null($this->password_changed_at);
    }

    /**
     * Mark password as changed (set password_changed_at to now)
     */
    public function markPasswordChanged(): void
    {
        $this->password_changed_at = now();
    }

    /**
     * Check if user is a manager
     */
    public function isManager(): bool
    {
        return $this->UserRole === 'Manager';
    }

    /**
     * Check if user is a student
     */
    public function isStudent(): bool
    {
        return $this->UserRole === 'Student';
    }

    /**
     * Check if user is a lecturer
     */
    public function isLecturer(): bool
    {
        return $this->UserRole === 'Lecturer';
    }

    /**
     * Get the student profile for this user
     */
    public function student()
    {
        return $this->hasOne(\App\Modules\Module1_UP\Models\studentModel::class, 'UserID', 'UserID');
    }

    /**
     * Get the lecturer profile for this user
     */
    public function lecturer()
    {
        return $this->hasOne(\App\Modules\Module1_UP\Models\lecturerModel::class, 'UserID', 'UserID');
    }

    /**
     * Get the manager profile for this user
     */
    public function manager()
    {
        return $this->hasOne(\App\Modules\Module1_UP\Models\managerModel::class, 'UserID', 'UserID');
    }

    /**
     * Generate a unique UserID
     */
    public static function generateUserID(): string
    {
        $lastUser = self::orderBy('id', 'desc')->first();
        $nextNumber = $lastUser ? ((int) substr($lastUser->UserID, 3)) + 1 : 1;
        return 'USR' . str_pad($nextNumber, 7, '0', STR_PAD_LEFT);
    }
}
