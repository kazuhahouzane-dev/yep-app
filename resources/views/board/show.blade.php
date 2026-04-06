<!DOCTYPE html>
<html>
<head>
    <title>/{{ $board->slug }}/ - {{ $board->name }} | Yep.org</title>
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
        .site-nav { display: flex; justify-content: space-between; align-items: center; background: #232f46; color: #fff; padding: 10px 20px; border-radius: 8px; margin: -10px -20px 16px -20px; }
        .site-nav .nav-left, .site-nav .nav-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .site-nav a { color: #edf2ff; font-size: 0.92rem; font-weight: bold; text-decoration: none; padding: 4px 8px; border-radius: 4px; }
        .site-nav a:hover { background: rgba(255,255,255,0.1); }
        .site-nav .site-logo { color: #fff; border: 1px solid rgba(255,255,255,.35); background: rgba(255,255,255,.08); }
        .site-nav .user-name { color: #d5e9ff; margin-right: 6px; }
        .site-nav button { background: transparent; border: 1px solid #ffb4b4; color: #ffb4b4; padding: 4px 8px; border-radius: 4px; cursor: pointer; }
        .site-nav button:hover { background: rgba(255, 180, 180, .17); }

        .board-ve-title { text-align: center; font-size: 1.8rem; margin-bottom: 15px; }

        .board-container { display:flex; flex-wrap:wrap; gap:15px; justify-content:center; }
        .thread-card { border:1px solid var(--card-border); border-radius:8px; padding:12px; width:300px; background:var(--card-bg); box-shadow:0 2px 5px rgba(0,0,0,0.1); cursor:pointer; position:relative; transition: transform 0.2s, box-shadow 0.2s; }
        .thread-card:hover { transform:translateY(-3px); box-shadow:0 6px 15px rgba(0,0,0,0.25); }
        .thread-card img { max-width:100%; max-height:160px; margin-top:5px; border-radius:4px; object-fit:cover; }
        .thread-info { font-size:0.85em; color:var(--muted); margin-top:5px; }
        .reply-count { position:absolute; top:10px; right:10px; font-size:0.75em; background:var(--reply-bg); color:#fff; padding:2px 6px; border-radius:4px; }
        @media (max-width:768px){ .thread-card{width:90%;} }

        .new-thread { border:1px solid var(--highlight); border-radius:8px; padding:15px; margin-bottom:20px; background: rgba(255,255,255,0.9); max-width:600px; margin-left:auto; margin-right:auto; display: none; }
        .new-thread.active { display: block; }
        .new-thread input[type="text"], .new-thread input[type="file"] { width:100%; margin-bottom:10px; padding:8px; border-radius:5px; border:1px solid var(--input-border); background:var(--input-bg); color:var(--text); }
        .new-thread button { padding:8px 15px; border:none; border-radius:5px; background:var(--button-bg); color:#fff; cursor:pointer; }
        .new-thread button:hover { background:var(--button-hover); }
        
        .create-thread-btn { 
            display: block; 
            margin: 0 auto 20px auto; 
            padding: 10px 20px; 
            background: var(--button-bg); 
            color: #fff; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            font-size: 16px;
            transition: background 0.2s;
        }
        .create-thread-btn:hover { 
            background: var(--button-hover); 
        }
        
        .back-link { 
            display: inline-block; 
            background: rgba(255,255,255,0.1); 
            border: 1px solid var(--card-border); 
            padding: 4px 12px; 
            margin-bottom: 15px; 
            text-decoration: none; 
            color: var(--text); 
            font-size: 14px;
            border-radius: 3px;
            transition: all 0.2s;
        }
        .back-link:hover { 
            background: rgba(255,255,255,0.2); 
            border-color: var(--highlight);
        }
        .back-arrow { margin-right: 6px; }
    </style>
</head>
<body class="{{ $bodyClass ?? 'yep-board' }}">

@include('partials.navbar')

<h1 class="board-ve-title">/{{ $board->slug }}/ - {{ $board->name }}</h1>
<a href="/" class="back-link">
    <span class="back-arrow">←</span>Return to Boards
</a>
<hr>

<!-- Create Thread Button -->
<button class="create-thread-btn" onclick="toggleNewThread()">Create a New Thread</button>

<!-- New Thread Form -->
<div class="new-thread" id="newThreadForm">
    <h4>Create a New Thread</h4>
    <form method="POST" action="{{ route('posts.store', $board->slug) }}" enctype="multipart/form-data">
        @csrf
        <input type="text" name="text" placeholder="Thread title or OP text..." required>
        <input type="file" name="image">
        <button type="submit">Post Thread</button>
    </form>
</div>

<!-- Threads -->
<div class="board-container">
@foreach($threads as $thread)
    @php
        $op = $thread->posts->first();
        $replyCount = $thread->posts->count() - 1;
        $snippet = $op ? \Illuminate\Support\Str::limit($op->text, 80) : 'No content yet';
    @endphp
    <a href="{{ route('threads.show', $thread->id) }}" style="text-decoration:none; color:inherit;">
        <div class="thread-card">
            <strong>Thread #{{ $thread->id }}</strong>
            <p>{{ $snippet }}</p>
            @if($op && $op->image)
                <img src="{{ asset('storage/'.$op->image) }}" alt="OP Image">
            @endif
            <div class="thread-info">
                @if($op)
                    OP #{{ $op->id }} - {{ $op->created_at->format('Y-m-d H:i') }}
                @else
                    <span style="color:gray;">No OP yet</span>
                @endif
            </div>
            <div class="reply-count">{{ max($replyCount,0) }} replies</div>
        </div>
    </a>
@endforeach
</div>

<script>
function toggleNewThread() {
    var form = document.getElementById('newThreadForm');
    var button = document.querySelector('.create-thread-btn');
    
    if (form.classList.contains('active')) {
        form.classList.remove('active');
        button.textContent = 'Create a New Thread';
    } else {
        form.classList.add('active');
        button.textContent = 'Cancel';
    }
}
</script>

</body>
</html>