<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('redes_sociais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('banda_id')->constrained()->onDelete('cascade'); // relação com bandas
            $table->string('nome'); // nome da rede social (Instagram, TikTok, etc)
            $table->string('url');  // link completo
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('redes_sociais');
    }
};
