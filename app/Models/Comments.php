<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comments extends Model
{
    protected $fillable = [
        'id_post',
        'id_user',
        'id_comment',
        'id_user_reply',
        'comment'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    // Parent comment
    public function parent()
    {
        return $this->belongsTo(Comments::class, 'id');
    }

    // Children reply
    public function replies()
    {
        return $this->hasMany(Comments::class, 'id_comment');
    }
}
