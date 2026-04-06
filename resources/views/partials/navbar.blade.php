<div class="navbar" style="background: #EEF2FF; border-bottom: 1px solid #CCC; padding: 8px 0;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="{{ url('/') }}" style="color: #005CAD; text-decoration: none; font-weight: bold; font-size: 16px;">
                    Yep.org
                </a>
                <a href="{{ route('boards.show', 'media') }}" style="color: #000; text-decoration: none; font-size: 14px;">/media/</a>
                <a href="{{ route('boards.show', 'advice') }}" style="color: #000; text-decoration: none; font-size: 14px;">/advice/</a>
                <a href="{{ route('boards.show', 'roundtable') }}" style="color: #000; text-decoration: none; font-size: 14px;">/roundtable/</a>
                <a href="{{ route('boards.show', 'nope') }}" style="color: #C62828; text-decoration: none; font-size: 14px;">/nope/</a>
            </div>
            
            <div style="display: flex; align-items: center; gap: 10px;">
                @if(auth()->check())
                    <span style="color: #666; font-size: 14px;">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" style="background: none; border: 1px solid #999; color: #666; padding: 2px 8px; font-size: 12px; cursor: pointer;">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" style="color: #000; text-decoration: none; font-size: 14px;">Login</a>
                    <a href="{{ route('register') }}" style="color: #000; text-decoration: none; font-size: 14px;">Register</a>
                @endif
            </div>
        </div>
    </div>
</div>