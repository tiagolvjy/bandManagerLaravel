<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('musicas', function (Blueprint $table) {
            if (!Schema::hasColumn('musicas', 'banda_id')) {
                $table->foreignId('banda_id')->constrained()->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('musicas', function (Blueprint $table) {
            if (Schema::hasColumn('musicas', 'banda_id')) {
                $table->dropForeign(['banda_id']);
                $table->dropColumn('banda_id');
            }
        });
    }
};
