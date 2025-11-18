<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('media', 'user_id')) {
            Schema::table('media', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('platform')->constrained('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            if (Schema::hasColumn('media', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });
    }
};
