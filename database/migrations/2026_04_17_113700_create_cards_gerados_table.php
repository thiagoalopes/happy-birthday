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
        Schema::create('cards_gerados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aniversariante_id')->constrained('aniversariantes')->cascadeOnDelete();
            $table->foreignId('fundo_id')->nullable()->constrained('fundos')->nullOnDelete();
            $table->date('data_ref');
            $table->string('arquivo_path');
            $table->text('mensagem_final')->nullable();
            $table->string('status', 30)->default('gerado');
            $table->string('hash_unico', 120)->nullable()->unique();
            $table->text('erro_detalhe')->nullable();
            $table->timestamp('gerado_em')->nullable();
            $table->timestamps();

            $table->unique(['aniversariante_id', 'data_ref']);
            $table->index('data_ref');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards_gerados');
    }
};
