<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Musica extends Model
{
    use HasFactory;

    protected $fillable = [
        'banda_id',
        'titulo',
        'artista',
        'album',
        'link_cifra',
        'link_spotify',
        'status'
    ];

    /** Música pertence a uma banda **/
    public function banda()
    {
        return $this->belongsTo(Banda::class);
    }

    /** Música pode pertencer a muitas setlists **/
    public function setlists()
    {
        return $this->belongsToMany(Setlist::class)
                    ->withPivot('ordem')
                    ->withTimestamps();
    }
}
