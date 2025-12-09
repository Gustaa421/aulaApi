<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Musica extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'artista',
        'album',
        'duracao',
        'genero',
        'ano'
    ];

    public function playlists(): BelongsToMany
    {
        return $this->belongsToMany(Playlist::class)
                    ->withPivot('ordem')
                    ->withTimestamps();
    }
}