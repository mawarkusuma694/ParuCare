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
        Schema::create('treatments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('current_month')->default(1); // Bulan ke berapa (1-6)
            $table->integer('total_months')->default(6);
            $table->enum('status', ['ongoing', 'completed', 'stopped'])->default('ongoing');
            $table->json('symptoms_log')->nullable(); // Log gejala harian
            $table->json('side_effects_log')->nullable(); // Log efek samping
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('treatments');
    }
};
