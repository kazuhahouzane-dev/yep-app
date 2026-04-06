<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Thread extends Model
{
    use HasFactory;

    protected $fillable = [
        'board_id',
        'user_id', // added
    ];

    // Link to the board
    public function board()
    {
        return $this->belongsTo(Board::class);
    }

    // Posts in the thread
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // Link to the user who created the thread
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}