<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use App\Models\Post;
use App\Models\Board;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Create a new thread with an OP post on a board
     */
    public function store(Request $request, $slug)
    {
        $board = Board::where('slug', $slug)->firstOrFail();

        $request->validate([
            'text' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        // Create a new thread
        $thread = Thread::create([
            'board_id' => $board->id,
            'user_id'  => auth()->check() ? auth()->id() : null,
        ]);

        // Store image if uploaded
        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
        }

        // Create the OP post with board_id included
        Post::create([
            'thread_id' => $thread->id,
            'board_id'  => $board->id, // <-- THIS IS THE CRITICAL FIX
            'parent_id' => null,
            'text'      => $request->text,
            'image'     => $path,
            'user_id'   => auth()->check() ? auth()->id() : null,
            'last_reply_at' => now(), // Set initial timestamp for OP posts
        ]);

        return redirect()->route('boards.show', $board->slug);
    }

    /**
     * Reply to an existing thread
     */
    public function reply(Request $request, Thread $thread)
    {
        $request->validate([
            'text' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
        }

        // Always include board_id when creating a reply
        Post::create([
            'thread_id' => $thread->id,
            'board_id'  => $thread->board_id, // <-- CRITICAL FIX
            'parent_id' => $request->parent_id ?? null,
            'text'      => $request->text,
            'image'     => $path,
            'user_id'   => auth()->check() ? auth()->id() : null,
        ]);

        // Update the parent post's last_reply_at timestamp
        if ($request->parent_id) {
            $parentPost = Post::find($request->parent_id);
            if ($parentPost) {
                $parentPost->last_reply_at = now();
                $parentPost->save();
            }
        }

        return redirect()->route('threads.show', $thread->id);
    }

    
    // Delete a post (and thread if it's the OP)
 public function destroy($id)
{
    $post = Post::findOrFail($id);
    $thread = $post->thread; // Get the thread

    $post->delete(); // Delete the post

    // Auto-delete thread if it has no more posts
    if ($thread->posts()->count() === 0) {
        $thread->delete();
    }

    return redirect()->back()->with('success', 'Post deleted.');
}
}