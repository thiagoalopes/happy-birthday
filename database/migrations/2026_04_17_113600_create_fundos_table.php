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
        Schema::create('fundos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('imagem_path');
            $table->unsignedSmallInteger('prioridade')->default(100);
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index(['ativo', 'prioridade']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fundos');
    }
};
