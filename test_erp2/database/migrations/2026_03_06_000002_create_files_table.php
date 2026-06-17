<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('files', function (Blueprint $table) {

            $table->id(); // Dosya ID
            $table->foreignId('project_id')->constrained()->cascadeOnDelete(); // Hangi projeye ait
            $table->string('file_name'); // Dosya adı
            $table->string('file_path'); // Storage yolu
            $table->string('source_language'); // Kaynak dil
            $table->string('target_language'); // Hedef dil
            $table->integer('word_count')->nullable(); // Kelime sayısı
            $table->enum('status', ['beklemede', 'devam', 'tamamlandi', 'iptal'])->default('beklemede'); // Dosya durumu
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};