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
        Schema::create('screenings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('cough_duration_days')->nullable(); // Durasi batuk dalam hari
            $table->boolean('has_fever')->default(false);
            $table->boolean('has_night_sweat')->default(false);
            $table->boolean('has_weight_loss')->default(false);
            $table->boolean('has_chest_pain')->default(false);
            $table->boolean('has_bloody_cough')->default(false);
            $table->boolean('has_contact_with_tb')->default(false);
            $table->enum('risk_level', ['rendah', 'sedang', 'tinggi'])->default('rendah');
            $table->text('recommendation')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('screenings');
    }
};
