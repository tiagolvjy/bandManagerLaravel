<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membros', function (Blueprint $table) {
            $table->id();
            $table->foreignId('banda_id')->constrained()->onDelete('cascade'); // relação com bandas
            $table->string('nome');
            $table->string('funcao')->nullable(); // função na banda: vocalista, guitarrista, etc.
            $table->string('foto')->nullable(); // foto do membro (opcional)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membros');
    }
};
