<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banda extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nome',
        'descricao',
        'foto'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function musicas()
    {
        return $this->hasMany(Musica::class, 'banda_id');
    }

    public function setlists()
    {
        return $this->hasMany(Setlist::class);
    }

    public function compromissos()
    {
        return $this->hasMany(Compromisso::class);
    }

    // 🔽 Adicionado
    public function membros()
    {
        return $this->hasMany(Membro::class);
    }

    public function redes()
    {
        return $this->hasMany(RedeSocial::class);
    }
}
