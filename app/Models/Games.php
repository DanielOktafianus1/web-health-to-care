<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Games extends Model
{
    protected $table = 'games';

    protected $fillable = [
        'thumbnail',
        'startTime',
        'endTime',
        'ttlGame',
        'desc'
    ];

    public function articles()
    {
        return $this->hasMany(ArticleGames::class, 'id_game', 'id');
    }

    public function scores()
    {
        return $this->hasMany(ScoreGame::class, 'id_artclGame', 'id');
    }
}
