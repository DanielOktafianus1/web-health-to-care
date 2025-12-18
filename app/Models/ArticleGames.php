<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class articleGames extends Model
{
    protected $table = 'article_games';

    protected $fillable = [
        'thumbnail',
        'linkGame',
        'titleGame',
        'healthTracker',
        'desc',
        'id_game'
    ];

    public function game()
    {
        return $this->belongsTo(Games::class, 'id_game', 'id');
    }
}
