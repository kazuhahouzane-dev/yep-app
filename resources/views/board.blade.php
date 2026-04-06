<!DOCTYPE html>
<html>
<head>
    <title>{{ $board->name }} - Yep.org</title>

    <style>
        /* Board page container */
        .board-container { display: flex; flex-wrap: wrap; gap: 15px; justify-content: center; margin-top: 15px; }

        /* Thread card */
        .thread-card {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 12px;
            width: 300px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
        }
        .thread-card:hover { transform: translateY(-3px); box-shadow: 0 6px 15px rgba(0,0,0,0.15); }

        /* Images inside thread cards */
        .thread-card img { max-width: 100%; max-height: 160px; display: block; margin-top: 5px; border-radius: 4px; object-fit: cover; cursor: pointer; transition: transform 0.2s; }
        .thread-card img:hover { transform: scale(1.05); }

        /* Thread info text */
        .thread-info { font-size: 0.85em; color: #555; margin-top: 5px; }

        /* Replies count badge */
        .thread-card .reply-count { position: absolute; top: 10px; right: 10px; font-size: 0.75em; background: #0099FF; color: #fff; padding: 2px 6px; border-radius: 4px; }

        /* New Thread box */
        .new-thread { border: 1px solid #0099FF; border-radius: 8px; padding: 15px; margin-bottom: 20px; background: #f0f8ff; max-width: 600px; margin-left: auto; margin-right: auto; }
        .new-thread input[type="text"], .new-thread input[type="file"] { width: 100%; margin-bottom: 10px; padding: 8px; border-radius: 5px; border: 1px solid #ccc; }
        .new-thread button { padding: 8px 15px; border: none; border-radius: 5px; background: #0099FF; color: #fff; cursor: pointer; }
        .new-thread button:hover { background: #0077cc; }

        @media (max-width: 768px) { .thread-card { width: 90%; } }
    </style>
</head>

<body>
    <div style="background:#222; padding:10px; margin:-20px -20px 20px -20px;">
        <a href="/" style="color:white; margin-right:15px; font-weight:bold;">Yep.org</a>
        <a href="/boards/media" style="color:white; margin-right:10px;">Media</a>
        <a href="/boards/advice" style="color:white; margin-right:10px;">Advice</a>
        <a href="/boards/roundtable" style="color:white; margin-right:10px;">Roundtable</a>
        <a href="/boards/nope" style="color:white;">Nope</a>
    </div>

    <h1>/{{ $board->slug }}/ - {{ $board->name }}</h1>
    <a href="/">← Back</a>
    <hr>

    <!-- New Thread Form -->
    <div class="new-thread">
        <h4>Create a New Thread</h4>
        <form method="POST" action="{{ route('threads.store', $board->slug) }}" enctype="multipart/form-data">
            @csrf
            <input type="text" name="text" placeholder="Thread title or OP text..." required>
            <input type="file" name="image">
            <button type="submit">Post Thread</button>
        </form>
    </div>

    <div class="board-container">
      @foreach($threads as $thread)
    @php
        $op = $thread->posts->first();
        $replyCount = $thread->posts()->count() - 1;
        $snippet = $op ? \Illuminate\Support\Str::limit($op->text, 80) : null;
    @endphp

    @if($op) <!-- Only show threads that actually have an OP -->
        <a href="{{ route('threads.show', $thread->id) }}" style="text-decoration:none; color:inherit;">
            <div class="thread-card">
                <strong>Thread #{{ $thread->id }}</strong>

                <!-- OP snippet -->
                <p>{{ $snippet }}</p>

                <!-- OP image -->
                @if($op->image)
                    <img src="{{ asset('storage/'.$op->image) }}" alt="OP image">
                @endif

                <!-- Thread info -->
                <div class="thread-info">
                    OP #{{ $op->id }} - {{ $op->created_at->format('Y-m-d H:i') }}
                </div>

                <!-- Replies count -->
                <div class="reply-count">
                    {{ max($replyCount, 0) }} replies
                </div>
            </div>
        </a>
    @endif
@endforeach
    </div>
</body>
</html>