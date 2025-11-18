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
        Schema::table('media', function (Blueprint $table) {
            if (!Schema::hasColumn('media', 'kategori_id')) {
                $table->unsignedBigInteger('kategori_id')->nullable()->after('kategori');
                $table->foreign('kategori_id')->references('id')->on('kategoris')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            if (Schema::hasColumn('media', 'kategori_id')) {
                $table->dropForeign('media_kategori_id_foreign');
                $table->dropColumn('kategori_id');
            }
        });
    }
};
