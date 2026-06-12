<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RedeSocial extends Model
{
    use HasFactory;
    protected $table = 'redes_sociais';
    protected $fillable = ['banda_id', 'nome', 'url'];

    public function banda()
    {
        return $this->belongsTo(Banda::class);
    }
}
