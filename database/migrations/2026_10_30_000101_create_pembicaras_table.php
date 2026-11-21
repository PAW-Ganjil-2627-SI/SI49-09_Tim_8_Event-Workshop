<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // dijalankan saat "php artisan migrate": membuat tabel pembicaras
    public function up(): void
    {
        Schema::create('pembicaras', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('keahlian');
            $table->text('profil')->nullable();
            $table->string('portofolio')->nullable();
            $table->timestamps();
        });
    }

    // dijalankan saat "php artisan migrate:rollback": menghapus tabel
    public function down(): void
    {
        Schema::dropIfExists('pembicaras');
    }
};
