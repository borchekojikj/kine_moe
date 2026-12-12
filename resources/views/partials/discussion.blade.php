{{-- One discussion. Expects $discussion. $withTitle also names the movie it is about. --}}
@php
    $reactions = $discussion->reactions(Auth::id());
@endphp
<article class="panel talk">
    <h3>{{ $discussion->title }}</h3>
    <p class="muted">
        {{ $discussion->user->username }}@if ($withTitle ?? false) about <a href="{{ route('titles.show', ['id' => $discussion->content_id]) }}">{{ $discussion->content->title }}</a>@endif, {{ $discussion->created_at ? \Carbon\Carbon::parse($discussion->created_at)->diffForHumans() : '' }}
    </p>
    <p class="text">{{ $discussion->description }}</p>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-secondary" data-open-discussion="{{ $discussion->id }}" data-title="{{ $discussion->title }}" data-text="{{ $discussion->description }}">
<span>Open, <span data-comment-count>{{ $discussion->comments_count }}</span> <span data-comment-word>{{ Str::plural('comment', $discussion->comments_count) }}</span></span>
        </button>
        <form class="d-flex flex-wrap gap-2" method="POST" action="{{ route('react-discussion', ['id' => $discussion->id]) }}" data-reactions>
            @csrf
            @foreach (['like' => ['Like', 'likes'], 'dislike' => ['Dislike', 'dislikes']] as $value => [$label, $key])
                <button type="submit" name="reaction" value="{{ $value }}" class="btn btn-toggle" aria-pressed="{{ $reactions['mine'] === $value ? 'true' : 'false' }}"><span>{{ $label }} <span data-count>{{ $reactions[$key] }}</span></span></button>
            @endforeach
        </form>
    </div>
</article>
