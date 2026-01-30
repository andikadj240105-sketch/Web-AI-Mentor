<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('mentors', function (Blueprint $table) {
        $table->id();
        $table->foreignId('educator_id')->constrained('users')->onDelete('cascade');
        $table->string('name'); // Contoh: "AI Mentor Karir"
        $table->string('slug')->unique(); // untuk url
        $table->string('category'); // Contoh: "Karir", "Bisnis"
        $table->text('bio');
        $table->string('voice_id')->nullable(); // ID Suara ElevenLabs
        $table->string('image')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mentors');
    }
};
