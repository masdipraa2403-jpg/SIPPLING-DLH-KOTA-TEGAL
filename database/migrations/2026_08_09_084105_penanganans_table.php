<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penanganans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaduan_id')->constrained('pengaduans')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('petugas_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->text('catatan')->nullable();
            $table->string('file_hasil')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penanganans');
    }
};