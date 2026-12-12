{{-- Expects $community, see App\Support\Community. --}}
@php
    $most = max(1, $community['genres']->max('users_count') ?? 1);
@endphp

<div class="stack">
    <section aria-labelledby="top-rated">
        <h2 id="top-rated" class="mb-3">Best rated by members</h2>
        @if ($community['topRated']->isEmpty())
            <div class="panel"><p class="m-0">Nobody has rated anything yet. Open a title on <a href="#home">Home</a> and give it stars.</p></div>
        @else
            <div class="wall">
                @foreach ($community['topRated'] as $film)
                    @include('partials.film')
                @endforeach
            </div>
        @endif
    </section>

    <div class="grid">
        <section class="panel" aria-labelledby="most-discussed">
            <h2 id="most-discussed">Most discussed</h2>
            <ul class="rows">
                @forelse ($community['mostDiscussed'] as $film)
                    <li>
                        <x-poster :content="$film" small />
                        <div><a href="{{ route('titles.show', ['id' => $film->id]) }}#discussions"><strong>{{ $film->title }}</strong></a><small>{{ $film->get_content_type->title }}, {{ $film->discussions_count }} {{ Str::plural('discussion', $film->discussions_count) }}</small></div>
                    </li>
                @empty
                    <li>No discussions yet.</li>
                @endforelse
            </ul>
        </section>

        <section class="panel" aria-labelledby="latest-comments">
            <h2 id="latest-comments">Latest comments</h2>
            <ul class="rows">
                @forelse ($community['comments'] as $comment)
                    <li>
                        <span class="face face--light" aria-hidden="true">{{ mb_strtoupper(mb_substr($comment->user->username, 0, 1)) }}</span>
                        <div>{{ $comment->comment }}<small>{{ $comment->user->username }} on <a href="{{ route('titles.show', ['id' => $comment->discussion->content_id]) }}#discussions">{{ $comment->discussion->content->title }}</a></small></div>
                    </li>
                @empty
                    <li>No comments yet.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <section aria-labelledby="artists">
        <h2 id="artists" class="mb-3">Artists in the community</h2>
        <div class="grid grid--pairs">
            @forelse ($community['artists'] as $artist)
                <article class="panel artist">
                    <span class="face" aria-hidden="true">{{ mb_strtoupper(mb_substr($artist->first_name, 0, 1)) }}</span>
                    <div>
                        <h3 class="m-0">{{ $artist->first_name }} {{ $artist->last_name }}</h3>
                        <p class="muted mb-2">{{ $artist->username }}{{ $artist->awards->contains('title', 'Verified') ? ', verified' : '' }}</p>
                        @if ($artist->info?->description)
                            <p class="mb-2">{{ Str::limit($artist->info->description, 160) }}</p>
                        @endif
                        <div class="tags">
                            @foreach ($artist->categories->unique('id')->take(4) as $genre)
                                <span class="tag">{{ $genre->title }}</span>
                            @endforeach
                        </div>
                    </div>
                </article>
            @empty
                <div class="panel"><p class="m-0">No artist has a public profile yet.</p></div>
            @endforelse
        </div>
    </section>

    <div class="grid">
        <section class="panel" aria-labelledby="most-points">
            <h2 id="most-points">Most points</h2>
            <ol class="rows">
                @forelse ($community['members'] as $member)
                    <li>
                        <span class="place" aria-hidden="true">{{ $loop->iteration }}</span>
                        <div><strong>{{ $member->username }}</strong><small>{{ $member->user_role->title === 'Artist' ? 'Artist' : 'Viewer' }}{{ $member->awards->isNotEmpty() ? ', ' . $member->awards->pluck('title')->unique()->implode(', ') : '' }}</small></div>
                        <strong class="num">{{ $member->points }} points</strong>
                    </li>
                @empty
                    <li>Nobody has points yet.</li>
                @endforelse
            </ol>
        </section>

        <section class="panel" aria-labelledby="favorite-genres">
            <h2 id="favorite-genres">Favorite genres</h2>
            <ul class="meters">
                @forelse ($community['genres'] as $genre)
                    <li><span>{{ $genre->title }}</span><i aria-hidden="true" style="width: {{ $genre->users_count / $most * 100 }}%"></i><span class="num">{{ $genre->users_count }}</span></li>
                @empty
                    <li>Nobody picked genres yet.</li>
                @endforelse
            </ul>
            <p class="muted mt-3 mb-0">How many members picked each genre.</p>
        </section>
    </div>
</div>
