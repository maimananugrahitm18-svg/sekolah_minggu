<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('point_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained('children')->cascadeOnDelete();
            $table->foreignId('session_id')->nullable()->constrained('game_sessions')->nullOnDelete();
            $table->integer('points');
            $table->string('description');
            $table->timestamps();

            $table->index(['child_id', 'created_at']);
            $table->unique(['session_id', 'description']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('point_transactions');
    }
};
