<!DOCTYPE html>
<html>
<head>
    <title>Thread #{{ $thread->id }} | {{ $thread->board->name }} - Yep.org</title>
    <style>
        :root {
            --text: #111;
            --muted: #555;
            --page-bg: #f5f5f5;
            --card-bg: #fff;
            --card-border: #ccc;
            --highlight: #0099ff;
            --reply-bg: #0099ff;
            --navbar-bg: #222;
            --navbar-text: #fff;
            --input-bg: #fff;
            --input-border: #ccc;
            --button-bg: #0099ff;
            --button-hover: #0077cc;
        }

        body.yep-board {
            --page-bg: #E0F2FE;
            --card-bg: #FFFFFF;
            --card-border: #0EA5E9;
            --highlight: #0077d9;
            --reply-bg: #0077d9;
            --navbar-bg: #005cad;
            --navbar-text: #f5fbff;
            --button-bg: #005cad;
            --button-hover: #00439a;
            --text: #0369A1;
            --muted: #0284C7;
        }

        body.nope-board {
            --page-bg: #FFEBEE;
            --card-bg: #FFFFFF;
            --card-border: #FFCDD2;
            --highlight: #C62828;
            --reply-bg: #C62828;
            --navbar-bg: #8B0000;
            --navbar-text: #FFFFFF;
            --button-bg: #C62828;
            --button-hover: #B71C1C;
            --text: #8B0000;
            --muted: #C62828;
        }

        html, body { margin:0; padding:0; font-family: Arial, sans-serif; background:var(--page-bg); color:var(--text); }
        .navbar { background:var(--navbar-bg); color:var(--navbar-text); padding:10px 20px; margin:0; display:flex; justify-content:space-between; align-items:center; }
        .navbar a { color:var(--navbar-text); margin-right:15px; text-decoration:none; }
        .navbar form { display:inline; }
        .navbar button { background:none; border:none; color:var(--navbar-text); cursor:pointer; }
        
        .container { max-width: 800px; margin: 20px auto; padding: 0 20px; }
        .thread-header { text-align: center; margin-bottom: 30px; }
        .thread-title { font-size: 24px; font-weight: bold; margin: 0; color: var(--text); }
        .thread-info { color: var(--muted); margin-top: 5px; }
        
        .post { border:1px solid var(--card-border); border-radius:8px; padding:15px; margin-bottom:20px; background:var(--card-bg); box-shadow:0 2px 4px rgba(0,0,0,0.1); }
        .post.op { border-left: 4px solid var(--highlight); }
        .post-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .post-number { font-weight: bold; color: var(--highlight); }
        .post-meta { font-size: 12px; color: var(--muted); }
        .post-content { line-height: 1.5; margin-bottom: 10px; }
        .post img { max-width:100%; margin-top:10px; border-radius:4px; }
        
        .reply-form { border:1px solid var(--highlight); border-radius:8px; padding:20px; background:var(--card-bg); max-width:800px; margin:30px auto; box-shadow:0 2px 4px rgba(0,0,0,0.1); }
        .reply-form h4 { margin-top: 0; color: var(--text); }
        .reply-form input[type="text"], .reply-form input[type="file"] { width:100%; margin-bottom:10px; padding:10px; border-radius:5px; border:1px solid var(--input-border); background:var(--input-bg); color:var(--text); }
        .reply-form button { padding:10px 20px; border:none; border-radius:5px; background:var(--button-bg); color:#fff; cursor:pointer; font-weight: bold; }
        .reply-form button:hover { background:var(--button-hover); }
        
        .back-link { 
            display: inline-block; 
            background: rgba(255,255,255,0.1); 
            border: 1px solid var(--card-border); 
            padding: 6px 12px; 
            text-decoration: none; 
            color: var(--navbar-text); 
            font-size: 14px;
            border-radius: 3px;
            transition: all 0.2s;
        }
        .back-link:hover { 
            background: rgba(255,255,255,0.2); 
            border-color: var(--highlight);
        }
        .back-arrow { margin-right: 6px; }
        
        .op-badge { 
            display: inline-block; 
            background: var(--highlight); 
            color: white; 
            padding: 2px 6px; 
            border-radius: 3px; 
            font-size: 10px; 
            font-weight: bold; 
            margin-left: 8px;
        }
    </style>
</head>
<body class="{{ $thread->board->type === 'nope' ? 'nope-board' : 'yep-board' }}">

<div class="navbar">
    <div>
        <a href="{{ url('/') }}" style="font-weight:bold;">Yep.org</a>
        <a href="{{ route('boards.show', $thread->board->slug) }}" class="back-link">
            <span class="back-arrow">←</span>Back to /{{ $thread->board->slug }}/
        </a>
    </div>
    <div>
        @if(auth()->check())
            Logged in as {{ auth()->user()->name }}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @endif
    </div>
</div>

<div class="container">
    <div class="thread-header">
        <h1 class="thread-title">Thread #{{ $thread->id }}</h1>
        <div class="thread-info">/ {{ $thread->board->slug }} / - {{ $thread->board->name }}</div>
    </div>

    <!-- Posts -->
    @foreach($thread->posts as $post)
    <div class="post {{ $loop->first ? 'op' : '' }}">
        <div class="post-header">
            <div>
                <span class="post-number">Post #{{ $post->id }}</span>
                @if($loop->first)
                    <span class="op-badge">OP</span>
                @endif
            </div>
            <div class="post-meta">{{ $post->created_at->format('Y-m-d H:i') }}</div>
        </div>
        <div class="post-content">{{ $post->text }}</div>
        @if($post->image)
            <img src="{{ asset('storage/'.$post->image) }}" alt="Post image">
        @endif
    </div>
    @endforeach

    <!-- Reply Form -->
    @if(auth()->check())
    <div class="reply-form">
        <h4>Reply to this thread</h4>
        <form method="POST" action="{{ route('posts.reply', $thread->id) }}" enctype="multipart/form-data">
            @csrf
            <input type="text" name="text" placeholder="Your reply..." required>
            <input type="file" name="image">
            <button type="submit">Post Reply</button>
        </form>
    </div>
    @else
    <div class="post" style="text-align: center; color: var(--muted);">
        <p>You must be <a href="{{ route('login') }}" style="color: var(--highlight);">logged in</a> to reply to this thread.</p>
    </div>
    @endif
</div>

</body>
</html>