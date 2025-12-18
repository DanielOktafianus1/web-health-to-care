<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScoreGame extends Model
{
    protected $table = 'score_games';

    protected $fillable = [
        'id_artclGame',
        'id_user',
        'id_hlthtrckr',
        'img',
        'score',
        'finishDate',
        'desc'
    ];


    public function targetCheck()
    {
        return $this->belongsTo(HealthTracker::class, 'id_hlthtrckr', 'id');
    }
}
