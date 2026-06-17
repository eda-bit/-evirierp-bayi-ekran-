<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('file_id')->constrained()->cascadeOnDelete(); // Hangi dosya
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Hangi çevirmen
            $table->enum('status', ['müsait', 'çalışıyor', 'tamamlandi'])->default('müsait');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};