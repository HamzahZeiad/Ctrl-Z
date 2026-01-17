<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create DOCUMENT table per ERD
 * Student submits documents (1:M relationship)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->string('DocID', 20)->primary();
            $table->string('MatricID', 20);
            $table->string('DocType', 100); // e.g., Proposal, Report, Thesis
            $table->string('FilePath', 500);
            $table->date('UploadDate');
            $table->string('Status', 50)->default('Pending'); // Pending, Approved, Rejected
            $table->timestamps();

            $table->foreign('MatricID')
                  ->references('MatricID')
                  ->on('students')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
