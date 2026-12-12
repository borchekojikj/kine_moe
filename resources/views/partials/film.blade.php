{{-- A title on the wall. Expects $film with its rating loaded. --}}
<article class="film">
    <a href="{{ route('titles.show', ['id' => $film->id]) }}">
        <x-poster :content="$film" />
        <h3>{{ $film->title }}</h3>
    </a>
    <span class="muted">{{ $film->get_content_type->title }}, {{ \Carbon\Carbon::parse($film->release_date)->format('Y') }}</span>
    @if ($film->ratings_avg_stars)
        <x-stars :average="$film->ratings_avg_stars" />
    @endif
</article>
