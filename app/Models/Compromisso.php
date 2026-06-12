<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compromisso extends Model
{
    use HasFactory;

    protected $fillable = [
        'banda_id', 'nome', 'descricao', 'data'
    ];

    // Compromisso pertence a uma banda
    public function banda()
    {
        return $this->belongsTo(Banda::class);
    }
}
