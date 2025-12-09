<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Playlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'descricao'
    ];

    public function musicas(): BelongsToMany
    {
        return $this->belongsToMany(Musica::class)
                    ->withPivot('ordem')
                    ->withTimestamps()
                    ->orderBy('ordem');
    }
}