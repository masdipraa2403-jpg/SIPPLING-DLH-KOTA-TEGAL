<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            $table->enum('status', [
                'diajukan',
                'menunggu_penanganan',
                'diproses',
                'selesai',
                'ditolak',
            ])->default('diajukan')->change();
        });
    }

    public function down(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            $table->enum('status', [
                'menunggu',
                'diproses',
                'selesai',
                'ditolak',
            ])->default('menunggu')->change();
        });
    }
};