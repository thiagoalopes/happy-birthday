<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CardsGerado extends Model
{
    use HasFactory;

    protected $table = 'cards_gerados';

    protected $fillable = [
        'aniversariante_id',
        'fundo_id',
        'data_ref',
        'arquivo_path',
        'mensagem_final',
        'status',
        'hash_unico',
        'erro_detalhe',
        'gerado_em',
    ];

    protected $casts = [
        'data_ref' => 'date',
        'gerado_em' => 'datetime',
    ];

    public function aniversariante(): BelongsTo
    {
        return $this->belongsTo(Aniversariante::class, 'aniversariante_id');
    }

    public function fundo(): BelongsTo
    {
        return $this->belongsTo(Fundo::class, 'fundo_id');
    }
}
