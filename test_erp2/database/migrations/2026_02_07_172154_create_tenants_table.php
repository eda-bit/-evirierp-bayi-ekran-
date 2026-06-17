<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();

            $table->string('name');                 // Şube adı
            $table->string('slug')->unique();       // URL / sistem anahtarı
            $table->unsignedInteger('user_limit');  // Kullanıcı limiti

            $table->string('company_phone')->nullable();
            $table->string('authorized_person')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
