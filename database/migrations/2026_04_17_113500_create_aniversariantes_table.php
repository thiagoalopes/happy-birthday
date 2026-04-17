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
        Schema::create('aniversariantes', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('foto_path');
            $table->unsignedTinyInteger('dia');
            $table->unsignedTinyInteger('mes');
            $table->text('mensagem_base')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index(['dia', 'mes']);
            $table->index('ativo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aniversariantes');
    }
};
