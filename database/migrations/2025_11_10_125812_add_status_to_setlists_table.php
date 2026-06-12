<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('setlists', function (Blueprint $table) {
            $table->string('status')->default('Ativa')->after('descricao');
        });
    }

    public function down(): void
    {
        Schema::table('setlists', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
