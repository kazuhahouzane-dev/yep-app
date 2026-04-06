<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Board;
use App\Models\Thread;

class BoardController extends Controller
{
    // Homepage: show all boards
    public function home()
    {
        $sfwBoards = Board::where('type', 'yep')->get();
        $nsfwBoards = Board::where('type', 'nope')->get();

        return view('home', compact('sfwBoards','nsfwBoards'));
    }

    // Board page: show threads
    public function show($slug)
    {
        $board = Board::where('slug', $slug)->firstOrFail();

        $threads = Thread::where('board_id', $board->id)
            ->with('posts')
            ->latest()
            ->get();

        $bodyClass = $board->type === 'nope' ? 'nope-board' : 'yep-board';

        return view('board.show', compact('board','threads','bodyClass'));
    }
}