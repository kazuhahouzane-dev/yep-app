<h1>Welcome to Yep.org</h1>

<h2>Choose a Board:</h2>

<select onchange="location = this.value;">
    <optgroup label="Yep Boards (Safe)">
        @foreach($boards->where('type','yep') as $board)
            <option value="{{ url('/board/'.$board->slug) }}">{{ $board->name }}</option>
        @endforeach
    </optgroup>
    <optgroup label="Nope Boards (NSFW)">
        @foreach($boards->where('type','nope') as $board)
            <option value="{{ url('/board/'.$board->slug) }}">{{ $board->name }}</option>
        @endforeach
    </optgroup>
</select>