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
        if (Schema::hasTable('kategoris')) {
            // Tambah kolom yang hilang jika belum ada
            if (!Schema::hasColumn('kategoris', 'nama')) {
                Schema::table('kategoris', function (Blueprint $table) {
                    $table->string('nama')->unique()->after('id');
                    $table->text('deskripsi')->nullable()->after('nama');
                    $table->enum('status', ['aktif', 'tidak_aktif'])->default('aktif')->after('deskripsi');
                });
            }
            return;
        }
        Schema::create('kategoris', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['aktif', 'tidak_aktif'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategoris');
    }
};
