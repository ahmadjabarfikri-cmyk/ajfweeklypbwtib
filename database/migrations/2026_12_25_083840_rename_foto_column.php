<?php

use App\Models\Mahasiswa;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table((new Mahasiswa)->getTable(), function (Blueprint $table) {
            $table->renameColumn('Foto', 'foto');
        });
    }

    public function down(): void
    {
        Schema::table((new Mahasiswa)->getTable(), function (Blueprint $table) {
            $table->renameColumn('foto', 'Foto');
        });
    }
};