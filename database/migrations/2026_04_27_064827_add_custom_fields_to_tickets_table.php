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
        Schema::table('tickets', function (Blueprint $table) {
            $table->date('request_date')->nullable();
            $table->date('work_date')->nullable();
            $table->integer('rating_kepuasan')->nullable();
            $table->integer('rating_respon')->nullable();
            $table->integer('rating_kualitas')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn([
                'request_date',
                'work_date',
                'rating_kepuasan',
                'rating_respon',
                'rating_kualitas',
            ]);
        });
    }
};
