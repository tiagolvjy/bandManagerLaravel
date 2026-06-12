<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('setlist_musica', function (Blueprint $table) {
            $table->id();
            $table->foreignId('setlist_id')->constrained()->onDelete('cascade');
            $table->foreignId('musica_id')->constrained()->onDelete('cascade');
            $table->integer('ordem')->nullable(); // posição da música no setlist
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setlist_musica');
    }
};
