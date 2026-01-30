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
    Schema::create('training_materials', function (Blueprint $table) {
        $table->id();
        $table->foreignId('mentor_id')->constrained('mentors')->onDelete('cascade');
        $table->string('file_name');
        $table->string('file_path');
        $table->string('file_size');
        $table->integer('total_pages')->default(0);
        $table->enum('status', ['processing', 'active', 'failed'])->default('processing');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_materials');
    }
};
