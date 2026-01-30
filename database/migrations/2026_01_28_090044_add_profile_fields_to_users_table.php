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
    Schema::table('users', function (Blueprint $table) {
        $table->string('phone')->nullable();
        $table->string('location')->nullable();
        $table->string('title')->nullable(); // Contoh: Senior Career Coach
        $table->text('bio')->nullable();
        $table->integer('years_experience')->nullable();
        $table->string('specialization')->nullable(); // Disimpan sebagai teks (koma)
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['phone', 'location', 'title', 'bio', 'years_experience', 'specialization']);
    });
}
};
