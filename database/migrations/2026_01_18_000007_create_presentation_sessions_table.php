<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create PRESENTATION_SESSION table per ERD
 * - Hosted by Venue (FK: VenueID)
 * - Student defends (FK: MatricID)
 * - Scheduled by Manager (FK: ManagerID)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presentation_sessions', function (Blueprint $table) {
            $table->string('SessionID', 20)->primary();
            $table->string('VenueID', 20);
            $table->string('MatricID', 20);
            $table->string('ManagerID', 20);
            $table->date('SessionDate');
            $table->time('StartTime');
            $table->time('EndTime');
            $table->string('SessionType', 50); // e.g., Proposal Defense, Final Defense
            $table->string('Status', 50)->default('Scheduled'); // Scheduled, Completed, Cancelled
            $table->integer('Duration')->nullable(); // Duration in minutes
            $table->timestamps();

            $table->foreign('VenueID')
                  ->references('VenueID')
                  ->on('venues')
                  ->onDelete('cascade');

            $table->foreign('MatricID')
                  ->references('MatricID')
                  ->on('students')
                  ->onDelete('cascade');

            $table->foreign('ManagerID')
                  ->references('ManagerID')
                  ->on('managers')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presentation_sessions');
    }
};
