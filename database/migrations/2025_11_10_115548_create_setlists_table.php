<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('setlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('banda_id')->constrained()->onDelete('cascade');
            $table->string('nome')->default('Setlist principal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setlists');
    }
};
