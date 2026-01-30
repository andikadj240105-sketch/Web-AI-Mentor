<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('mentors', function (Blueprint $table) {
            // Menambahkan kolom user_id setelah kolom id
            // Nullable dulu agar tidak error jika sudah ada data
            $table->unsignedBigInteger('user_id')->nullable()->after('id'); 
            
            // Menjadikannya Foreign Key (Opsional tapi bagus)
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('mentors', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};