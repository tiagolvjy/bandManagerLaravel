<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membro extends Model
{
    use HasFactory;

    protected $fillable = ['banda_id', 'nome', 'funcao'];

    public function banda()
    {
        return $this->belongsTo(Banda::class);
    }
}
