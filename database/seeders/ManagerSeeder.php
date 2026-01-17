<?php

namespace Database\Seeders;

use App\Modules\Module1_UP\Models\userModel;
use App\Modules\Module1_UP\Models\managerModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * ManagerSeeder - Creates a default manager account
 */
class ManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Generate UserID for manager
        $userID = userModel::generateUserID();

        // Create manager user account
        $user = userModel::create([
            'UserID' => $userID,
            'Username' => 'admin',
            'name' => 'System Administrator',
            'email' => 'admin@ctrlz.com',
            'password' => Hash::make('password123'),
            'UserRole' => 'Manager',
            'account_status' => 'Active', // Manager starts as Active
            'password_changed_at' => now(), // No forced password change for seeded manager
        ]);

        // Create manager profile
        managerModel::create([
            'ManagerID' => managerModel::generateManagerID(),
            'UserID' => $userID,
            'Department' => 'System Administration',
        ]);

        $this->command->info('Default manager account created:');
        $this->command->info('Username: admin');
        $this->command->info('Email: admin@ctrlz.com');
        $this->command->info('Password: password123');
        $this->command->warn('Please change the password after first login!');
    }
}
