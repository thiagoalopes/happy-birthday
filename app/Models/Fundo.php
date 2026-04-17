<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fundo extends Model
{
    use HasFactory;

    protected $table = 'fundos';

    protected $fillable = [
        'titulo',
        'imagem_path',
        'prioridade',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function cardsGerados(): HasMany
    {
        return $this->hasMany(CardsGerado::class, 'fundo_id');
    }
}
