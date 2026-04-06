<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yep.org</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #EEF2FF; 
            margin: 0; 
            padding: 0;
            color: #000;
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; margin-bottom: 40px; }
        .header h1 { font-size: 32px; margin: 0; color: #000; font-weight: bold; }
        .header p { margin: 10px 0; color: #666; font-size: 16px; }
        
        .back-link { 
            display: inline-block; 
            background: #F0F0F0; 
            border: 1px solid #CCC; 
            padding: 4px 12px; 
            margin-bottom: 20px; 
            text-decoration: none; 
            color: #000; 
            font-size: 14px;
            border-radius: 3px;
            transition: all 0.2s;
        }
        .back-link:hover { 
            background: #E0E0E0; 
            border-color: #999;
        }
        .back-arrow { margin-right: 6px; }
        
        .board-section { margin-bottom: 40px; }
        .section-title { 
            font-size: 18px; 
            font-weight: bold; 
            margin-bottom: 15px; 
            padding: 8px 0;
            border-bottom: 1px solid #CCC;
        }
        .yep-title { color: #005CAD; }
        .nope-title { color: #8B0000; }
        
        .board-list { display: flex; flex-wrap: wrap; gap: 8px; }
        .board-item {
            display: inline-block;
            padding: 6px 12px;
            margin: 2px;
            text-decoration: none;
            font-size: 14px;
            border: 1px solid;
            border-radius: 3px;
            transition: all 0.2s;
        }
        .board-item:hover { text-decoration: underline; }
        
        .yep-board { 
            background: #E0F2FE; 
            border-color: #0EA5E9; 
            color: #0369A1;
        }
        .yep-board:hover { 
            background: #BAE6FD; 
            border-color: #0284C7;
        }
        
        .nope-board { 
            background: #FFEBEE; 
            border-color: #FFCDD2; 
            color: #C62828;
        }
        .nope-board:hover { 
            background: #FFCDD2; 
            border-color: #EF9A9A;
        }
        
        .warning { 
            background: #FFEBEE; 
            border: 1px solid #FFCDD2; 
            padding: 8px; 
            margin-bottom: 15px; 
            font-size: 12px; 
            color: #C62828;
        }
        
        .divider { 
            height: 1px; 
            background: #CCC; 
            margin: 30px 0; 
        }
    </style>
</head>
<body>

@include('partials.navbar')

<div class="container">
    <div class="header">
        <h1>Yep.org</h1>
        <p>Community Boards</p>
    </div>

    <!-- Yep Boards -->
    <div class="board-section">
        <div class="section-title yep-title">Safe For Work</div>
        <div class="board-list">
            @forelse($sfwBoards as $board)
                <a href="{{ route('boards.show', $board->slug) }}" class="board-item yep-board">
                    /{{ $board->slug }}/ - {{ $board->name }}
                </a>
            @empty
                <span style="color: #666;">No Yep boards available.</span>
            @endforelse
        </div>
    </div>

    <div class="divider"></div>

    <!-- Nope Boards -->
    <div class="board-section">
        <div class="section-title nope-title">NSFW</div>
        <div class="warning">
            ⚠ The following boards may contain NSFW (Not Safe For Work) content.
        </div>
        <div class="board-list">
            @forelse($nsfwBoards as $board)
                <a href="{{ route('boards.show', $board->slug) }}" class="board-item nope-board">
                    /{{ $board->slug }}/ - {{ $board->name }}
                </a>
            @empty
                <span style="color: #666;">No Nope boards available.</span>
            @endforelse
        </div>
    </div>
</div>

</body>
</html>