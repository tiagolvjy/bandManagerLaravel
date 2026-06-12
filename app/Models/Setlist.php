<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setlist extends Model
{
    use HasFactory;

    // Inclui o campo 'status' para permitir atualização e criação -> esqueci de colocar recriando
    protected $fillable = ['banda_id', 'nome', 'descricao', 'status'];

    public function banda()
    {
        return $this->belongsTo(Banda::class);
    }

    public function musicas()
    {
        return $this->belongsToMany(Musica::class, 'setlist_musica')
                    ->withPivot('ordem')
                    ->withTimestamps()
                    ->orderBy('setlist_musica.ordem');
    }
}
