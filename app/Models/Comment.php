<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'user_id',
        'content',
        'commentable',
    ];
    public function commentable()  {
        return $this->morphTo();
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // Mutator for To clean comment content
    public function setContentAttribute($value)
    {
        $this->attributes['content'] = trim(strip_tags($value));
    }

}
