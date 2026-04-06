<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'thread_id',
        'board_id',
        'parent_id',
        'text',
        'image',
        'user_id',
        'last_reply_at',
    ];

    public function thread() { return $this->belongsTo(Thread::class); }
    public function board() { return $this->belongsTo(Board::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function replies() { return $this->hasMany(Post::class, 'parent_id'); }
}