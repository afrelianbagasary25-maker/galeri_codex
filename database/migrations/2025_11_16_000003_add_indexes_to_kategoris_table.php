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
        Schema::table('kategoris', function (Blueprint $table) {
            // Tambah index untuk kolom nama (untuk unique check yang lebih cepat)
            if (!Schema::hasIndex('kategoris', 'kategoris_nama_unique')) {
                $table->unique('nama');
            }
            
            // Tambah index untuk status (untuk filtering)
            if (!Schema::hasIndex('kategoris', 'kategoris_status_index')) {
                $table->index('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kategoris', function (Blueprint $table) {
            $table->dropUnique('kategoris_nama_unique');
            $table->dropIndex('kategoris_status_index');
        });
    }
};
