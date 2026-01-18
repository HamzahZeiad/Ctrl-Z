<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Update tables to match the Data Dictionary specifications exactly
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // STUDENT table: Change Semester from VARCHAR to INT
        Schema::table('students', function (Blueprint $table) {
            $table->integer('Semester')->change();
        });

        // LECTURER table: Make Expertise and Role nullable
        Schema::table('lecturers', function (Blueprint $table) {
            $table->string('Expertise', 100)->nullable()->change();
            $table->string('Role', 20)->nullable()->change();
        });

        // DOCUMENT table: Change UploadDate from DATE to DATETIME
        Schema::table('documents', function (Blueprint $table) {
            $table->dateTime('UploadDate')->change();
        });

        // PRESENTATION_SESSION table: Remove Duration column (not in Data Dictionary)
        Schema::table('presentation_sessions', function (Blueprint $table) {
            $table->dropColumn('Duration');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // STUDENT table: Revert Semester to VARCHAR
        Schema::table('students', function (Blueprint $table) {
            $table->string('Semester', 50)->change();
        });

        // LECTURER table: Make Expertise and Role NOT NULL again
        Schema::table('lecturers', function (Blueprint $table) {
            $table->string('Expertise', 255)->nullable(false)->change();
            $table->string('Role', 255)->nullable(false)->change();
        });

        // DOCUMENT table: Revert UploadDate to DATE
        Schema::table('documents', function (Blueprint $table) {
            $table->date('UploadDate')->change();
        });

        // PRESENTATION_SESSION table: Add Duration column back
        Schema::table('presentation_sessions', function (Blueprint $table) {
            $table->integer('Duration')->nullable();
        });
    }
};
