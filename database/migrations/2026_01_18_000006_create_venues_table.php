<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create VENUE table per ERD
 * Venue hosts presentation sessions
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('venues', function (Blueprint $table) {
            $table->string('VenueID', 20)->primary();
            $table->string('RoomName', 100);
            $table->integer('Capacity');
            $table->string('Location', 255);
            $table->boolean('IsAvailable')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('venues');
    }
};
