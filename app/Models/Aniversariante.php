<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aniversariante extends Model
{
    use HasFactory;

    protected $table = 'aniversariantes';

    protected $fillable = [
        'nome',
        'foto_path',
        'dia',
        'mes',
        'mensagem_base',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function cardsGerados(): HasMany
    {
        return $this->hasMany(CardsGerado::class, 'aniversariante_id');
    }
}
