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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('status')->default('Open'); // Open, In Progress, Resolved, Closed
            $table->string('priority')->default('Medium'); // Low, Medium, High, Urgent
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // Reporter
            $table->foreignId('agent_id')->nullable()->constrained('users')->nullOnDelete(); // IT Staff
            $table->foreignId('asset_id')->nullable()->constrained('assets')->nullOnDelete();
            $table->integer('rating')->nullable(); // 1-5
            $table->text('rating_comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
