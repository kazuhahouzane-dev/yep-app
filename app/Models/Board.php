<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Board extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
        'is_nsfw'
    ];                        

public function thread()
{
    return $this->belongsTo(Thread::class);
}

public function replies()
{
    return $this->hasMany(Post::class, 'parent_id');
}
public function threads()
{
    return $this->hasMany(Thread::class);
}
}
