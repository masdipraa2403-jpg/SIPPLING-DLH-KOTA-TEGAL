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
        Schema::table('pengaduans', function (Blueprint $table) {
            $table->string('kode_pengajuan', 30)
            ->nullable()
            ->unique()
            ->before('jenis_pengaduan');
            $table->renameColumn('foto', 'file');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            $table->dropUnique(['kode_pengajuan']);
            $table->renameColumn('file', 'foto');
        });
    }
};
