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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->enum('tipe', ['foto', 'video']);
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            // untuk foto simpan path file; untuk video simpan url embed
            $table->string('path_or_url');
            $table->string('platform')->nullable(); // youtube/vimeo untuk video
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
