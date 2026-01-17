<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('UserID', 10)->unique()->after('id');
            $table->string('Username')->unique()->after('UserID');
            $table->string('UserRole')->default('Student')->after('email'); // Student, Lecturer, Manager
            $table->string('account_status')->default('Pending')->after('UserRole'); // Pending, Active
            $table->timestamp('password_changed_at')->nullable()->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['UserID', 'Username', 'UserRole', 'account_status', 'password_changed_at']);
        });
    }
};
