<!DOCTYPE html>
<html>
<head>
    <title>Thread #{{ $thread->id }}</title>
    <style>
        :root {
            --text: #000000;
            --muted: #0284C7;
            --page-bg: #E0F2FE;
            --card-bg: #FFFFFF;
            --card-border: #0EA5E9;
            --accent: #0077d9;
            --nav-bg: #005cad;
            --nav-text: #f5fbff;
            --btn-bg: #005cad;
            --btn-hover: #00439a;
            --input-bg: #FFFFFF;
            --input-border: #0EA5E9;
        }
        body.nope-board {
            --page-bg: #FFEBEE;
            --card-bg: #FFFFFF;
            --card-border: #FFCDD2;
            --accent: #C62828;
            --nav-bg: #8B0000;
            --nav-text: #FFFFFF;
            --btn-bg: #C62828;
            --btn-hover: #B71C1C;
            --input-bg: #FFFFFF;
            --input-border: #FFCDD2;
            --text: #000000;
            --muted: #C62828;
        }

        html, body { margin:0; padding:0; font-family: Arial, sans-serif; background: var(--page-bg); color: var(--text); }
        .site-nav { display: flex; justify-content: space-between; align-items: center; background: #232f46; color: #fff; padding: 10px 20px; border-radius: 8px; margin: -10px -20px 16px -20px; }
        .site-nav .nav-left, .site-nav .nav-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .site-nav a { color: #edf2ff; font-size: 0.92rem; font-weight: bold; text-decoration: none; padding: 4px 8px; border-radius: 4px; }
        .site-nav a:hover { background: rgba(255,255,255,0.1); }
        .site-nav .site-logo { color: #fff; border: 1px solid rgba(255,255,255,.35); background: rgba(255,255,255,.08); }
        .site-nav .user-name { color: #d5e9ff; margin-right: 6px; }
        .site-nav button { background: transparent; border: 1px solid #ffb4b4; color: #ffb4b4; padding: 4px 8px; border-radius: 4px; cursor: pointer; }
        .site-nav button:hover { background: rgba(255, 180, 180, .17); }

        a { text-decoration: none; color: var(--accent); }
        .main-wrap { max-width: 1080px; margin: 0 auto; padding: 0 20px 20px; }
        .board-badge { font-size: 0.85rem; background: var(--accent); color: #fff; padding: 2px 8px; border-radius: 4px; margin-left: 8px; }

        .thread-header { display:flex; justify-content:space-between; align-items:center; margin-bottom: 15px; flex-wrap:wrap; }
        .thread-header .center-content { display:flex; justify-content:center; align-items:center; gap: 12px; flex: 1; }
        .thread-title { font-size: 1.45rem; font-weight: bold; }

        .post { border: 1px solid var(--card-border); border-radius: 7px; background: var(--card-bg); margin-bottom: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); padding: 12px; }
        .post.op { border-left: 4px solid var(--accent); }
        .post-header { display:flex; justify-content:space-between; align-items:center; margin-bottom: 5px; font-size: 0.90rem; color: var(--muted); flex-wrap:wrap; gap:8px; }
        .post-header strong { color: var(--text); }
        .post-header .reply-ref { color: var(--accent); font-weight: bold; text-decoration: none; cursor: pointer; }
        .post-header .reply-ref:hover { text-decoration: underline; }
        .post-header .left-section { display: flex; align-items: center; gap: 8px; }
        .post-header .right-section { display: flex; align-items: center; gap: 8px; }
        .post-content { display: flex; gap: 20px; align-items: flex-start; }
        .post-content img { flex-shrink: 0; margin-right: 8px; }
        .post-content .text-content { flex: 1; padding-top: 4px; }
        .post img { max-width: 280px; margin: 0; border-radius: 6px; object-fit: cover; cursor: pointer; transition: transform 0.2s ease, box-shadow 0.2s ease; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .post img:hover { transform: scale(1.03); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }

        .reply-box { display: none; margin-top: 10px; border-top: 1px solid var(--card-border); padding-top: 8px; }
        .reply-box input[type="text"], .reply-box input[type="file"] { width: 100%; margin-bottom: 8px; padding: 8px; border:1px solid var(--input-border); border-radius:5px; background: var(--input-bg); color: var(--text); }
        .reply-box button { padding: 8px 12px; border: none; border-radius: 5px; background: var(--btn-bg); color: #fff; cursor: pointer; }
        .reply-box button:hover { background: var(--btn-hover); }
        .reply-btn { font-size:0.82em; background: var(--btn-bg); color: #fff; border: none; border-radius: 4px; padding: 4px 8px; cursor: pointer; }
        .reply-btn:hover { background: var(--btn-hover); }
        .replies { margin-left: 0px; }

        .action-set { display: flex; gap: 8px; }
        
        .delete-btn { 
            font-size:0.82em; 
            background: rgba(255,255,255,0.2); 
            color: var(--accent); 
            border: 1px solid var(--accent); 
            border-radius: 4px; 
            padding: 4px 8px; 
            cursor: pointer;
            transition: all 0.2s;
        }
        .delete-btn:hover { 
            background: var(--accent); 
            color: white;
        }
        
        .reply-reference {
            font-size: 0.85em;
            color: var(--muted);
            font-style: italic;
            margin-bottom: 8px;
            padding: 4px 8px;
            background: rgba(255,255,255,0.5);
            border-radius: 4px;
            border-left: 3px solid var(--accent);
        }
    </style>
</head>
<body class="{{ $bodyClass ?? 'yep-board' }}">
@include('partials.navbar')
<div class="main-wrap">

<div class="thread-header">
    <div>
        <a href="{{ url('/') }}">← Home</a>
    </div>
    <div class="center-content">
        <span class="thread-title">Thread #{{ $thread->id }}</span>
        @if($thread->board)
            <span class="board-badge">/{{ $thread->board->slug }}/ {{ ucfirst($thread->board->type) }}</span>
        @endif
    </div>
    <div>
        <!-- Empty div for spacing -->
    </div>
</div>

@php
    $op = $thread->posts->first();
    $replies = $thread->posts->skip(1);
    // Create a lookup for posts to find what each reply is responding to
    $postLookup = [];
    foreach($thread->posts as $post) {
        $postLookup[$post->id] = $post;
    }
@endphp

<!-- OP post -->
<div class="post op" id="post-{{ $op->id }}">
    <div class="post-header">
        <div>
            <strong>OP #{{ $op->id }}</strong>
            <span>{{ $op->created_at }}</span>
            <span> - Posted by: {{ $op->user ? $op->user->name : 'Anonymous' }}</span>
        </div>
        <div>
            @if(auth()->check() && auth()->id() === $op->user_id)
                <form method="POST" action="{{ route('posts.delete', $op->id) }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-btn">Delete</button>
                </form>
            @endif
            <button class="reply-btn" onclick="toggleReply({{ $op->id }})">Reply</button>
        </div>
    </div>

    <div class="post-content">
        @if($op->image)
            <img src="{{ asset('storage/'.$op->image) }}" alt="OP Image">
        @endif
        <div class="text-content">
            <p>{{ $op->text }}</p>
        </div>
    </div>

    <div id="replyBox{{ $op->id }}" class="reply-box">
        @guest
            <p>Posting as anonymous. <a href="{{ route('login') }}">Login</a> for extra features.</p>
        @endguest
        <form method="POST" action="{{ route('posts.reply', $thread->id) }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="parent_id" value="{{ $op->id }}">
            <input type="text" name="text" placeholder="Reply to OP..." required autocomplete="off">
            <input type="file" name="image">
            <button type="submit">Send</button>
        </form>
    </div>
</div>

<!-- Replies -->
<div class="replies">
@foreach($replies as $reply)
    <div class="post" id="post-{{ $reply->id }}">
        <div class="post-header">
            <div class="left-section">
                <strong>#{{ $reply->id }}</strong>
                <span>{{ $reply->created_at }}</span>
                <span> - Posted by: {{ $reply->user ? $reply->user->name : 'Anonymous' }}</span>
            </div>
            <div class="right-section">
                @if($reply->parent_id)
                    @if($reply->parent_id == $op->id)
                        <a href="#post-{{ $op->id }}" class="reply-ref">>>OP</a>
                    @else
                        @php
                            $parentPost = $postLookup[$reply->parent_id] ?? null;
                        @endphp
                        @if($parentPost)
                            <a href="#post-{{ $parentPost->id }}" class="reply-ref">>>{{ $parentPost->id }}</a>
                        @endif
                    @endif
                @endif
                @if(auth()->check() && auth()->id() === $reply->user_id)
                    <form method="POST" action="{{ route('posts.delete', $reply->id) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn">Delete</button>
                    </form>
                @endif
                <button class="reply-btn" onclick="toggleReply({{ $reply->id }})">Reply</button>
            </div>
        </div>

        <div class="post-content">
            @if($reply->image)
                <img src="{{ asset('storage/'.$reply->image) }}" alt="Reply Image">
            @endif
            <div class="text-content">
                <p>{{ $reply->text }}</p>
            </div>
        </div>

        <div id="replyBox{{ $reply->id }}" class="reply-box">
            @guest
                <p>Posting as anonymous. <a href="{{ route('login') }}">Login</a> for extra features.</p>
            @endguest
            <form method="POST" action="{{ route('posts.reply', $thread->id) }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="parent_id" value="{{ $reply->id }}">
                <input type="text" name="text" placeholder="Reply to #{{ $reply->id }}..." required autocomplete="off">
                <input type="file" name="image">
                <button type="submit">Send</button>
            </form>
        </div>
    </div>
@endforeach
</div>

<script>
function toggleReply(id){
    var box = document.getElementById('replyBox'+id);
    box.style.display = (box.style.display === 'none') ? 'block' : 'none';
}
</script>
</div> <!-- .main-wrap -->

</body>
</html>