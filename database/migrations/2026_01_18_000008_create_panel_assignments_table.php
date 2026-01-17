<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create PANEL_ASSIGNMENT table per ERD
 * - Session has panel assignments (FK: SessionID)
 * - Lecturer assigned to panel (FK: StaffID)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('panel_assignments', function (Blueprint $table) {
            $table->string('PanelID', 20)->primary();
            $table->string('SessionID', 20);
            $table->string('StaffID', 20);
            $table->string('Role', 100); // e.g., Chairperson, Examiner, Supervisor
            $table->timestamps();

            $table->foreign('SessionID')
                  ->references('SessionID')
                  ->on('presentation_sessions')
                  ->onDelete('cascade');

            $table->foreign('StaffID')
                  ->references('StaffID')
                  ->on('lecturers')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('panel_assignments');
    }
};
