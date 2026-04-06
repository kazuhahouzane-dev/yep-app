<?php

namespace App\Http\Controllers;

use App\Models\Thread;

class ThreadController extends Controller
{
    public function store(Request $request, Board $board)
{
    $request->validate([
        'text' => 'required',
        'image' => 'required|image|max:2048', // OP threads require an image
    ]);

    $thread = Thread::create([
        'board_id' => $board->id,
        'user_id' => auth()->check() ? auth()->id() : null,
    ]);

    $path = $request->file('image')->store('posts', 'public');

    Post::create([
        'thread_id' => $thread->id,
        'text' => $request->text,
        'image' => $path,
        'user_id' => auth()->check() ? auth()->id() : null,
    ]);

    return redirect()->route('boards.show', $board->slug);
}


    public function destroy($id)
    {
        $thread = Thread::findOrFail($id);

        $thread->posts()->delete();
        $thread->delete();

        return redirect()->back();
    }

    public function show($id)
{
    $thread = Thread::with(['posts', 'board'])->findOrFail($id);
    $bodyClass = $thread->board && $thread->board->type === 'nope' ? 'nope-board' : 'yep-board';

    return view('thread', compact('thread', 'bodyClass'));
}

    
}