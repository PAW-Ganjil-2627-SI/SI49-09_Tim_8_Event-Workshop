<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // tabel riwayat institusi, satu pembicara bisa punya banyak riwayat
    public function up(): void
    {
        Schema::create('riwayat_institusis', function (Blueprint $table) {
            $table->id();
            // foreign key ke tabel pembicaras, ikut terhapus kalau pembicaranya dihapus
            $table->foreignId('pembicara_id')->constrained('pembicaras')->cascadeOnDelete();
            $table->string('institusi');
            $table->string('jabatan')->nullable();
            $table->string('tahun')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_institusis');
    }
};
