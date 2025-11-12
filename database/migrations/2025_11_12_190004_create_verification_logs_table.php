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
        Schema::create('verification_logs', function (Blueprint $table) {
            $table->id();

            // Inovasi yang diverifikasi
            $table->foreignId('innovation_id')->constrained('innovations')->onDelete('cascade');

            // Siapa yang melakukan aksi (Staf/Reviewer)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            $table->string('action'); // e.g., 'SUBMITTED', 'VERIFIED_STAF', 'ASSIGNED_REVIEWER', 'APPROVED'
            $table->text('notes')->nullable(); // Catatan dari staf atau reviewer

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verification_logs');
    }
};
