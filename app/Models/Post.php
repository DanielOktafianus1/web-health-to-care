<?php

namespace App\Models;

use Dom\Comment;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $table = 'posts';
    protected $fillable = [
        'id_user',
        'postImg',
        'desc',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function likes()
    {
        return $this->hasMany(Likes::class, 'id_post', 'id');
    }

    public function comments()
    {
        return $this->hasMany(Comments::class, 'id_post')
            // ->whereNull('id_comment')
            ->with('replies.replies');
    }
}
