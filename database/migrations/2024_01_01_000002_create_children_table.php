<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('children', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->string('participant_code', 32)->unique();
            $table->string('nickname', 60);
            $table->string('avatar')->nullable();
            $table->unsignedInteger('total_points')->default(0)->index();
            $table->unsignedInteger('total_stars')->default(0);
            $table->unsignedInteger('level')->default(1);
            $table->enum('status', ['active', 'inactive'])->default('active')->index();
            $table->timestamps();

            $table->index(['class_id', 'total_points']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('children');
    }
};
