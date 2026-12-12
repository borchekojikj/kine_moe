@extends('layouts.app')

@section('title', $title->title)

@section('content')
@php
    $type = $title->get_content_type->title;
    $released = \Carbon\Carbon::parse($title->release_date);
    $labels = ['Director' => 'Directed by', 'Host' => 'Hosted by', 'Actor' => 'Cast', 'Writer' => 'Written by', 'Producer' => 'Produced by', 'Cinematographer' => 'Camera', 'Editor' => 'Edited by', 'Costume designer' => 'Costumes', 'Graphic Designer' => 'Graphics', 'Manager' => 'Management'];
@endphp

<div class="title-page stack">
    <a class="back" href="{{ route('home') }}">All titles</a>

    @if (session('status'))
        <div class="alert alert-success m-0" role="status">{{ session('status') }}</div>
    @endif

    <section class="title-top">
        <x-poster :content="$title" />
        <div>
            <p class="muted mb-2">{{ $type }}, {{ $released->isFuture() ? 'from' : '' }} {{ $released->format('j F Y') }}</p>
            <h1 class="mb-3">{{ $title->title }}</h1>
            <x-stars :average="$title->ratings_avg_stars" :count="$title->ratings_count" class="stars--big" />
            <div class="tags my-3">
                @foreach ($title->categories->unique('id') as $genre)
                    <span class="tag">{{ $genre->title }}</span>
                @endforeach
            </div>
            <p class="lead">{{ $title->description }}</p>
            <div class="d-flex flex-wrap gap-2 mt-4">
                @if (Str::startsWith($title->content_link, ['http://', 'https://']))
                    <a class="btn btn-danger-solid" href="{{ $title->content_link }}" target="_blank" rel="noopener">{{ $type === 'Podcast' ? 'Listen' : 'Watch' }}</a>
                @endif
                <a class="btn btn-primary" href="#start">Start a discussion</a>
            </div>
        </div>
    </section>

    <div class="title-grid">
        <div class="stack">
            <section id="discussions" aria-labelledby="discussions-title">
                <h2 id="discussions-title" class="mb-3">{{ $discussions->count() }} {{ Str::plural('discussion', $discussions->count()) }}</h2>
                <div class="stack" style="gap: 14px">
                    @forelse ($discussions as $discussion)
                        @include('partials.discussion')
                    @empty
                        <div class="panel"><p class="m-0">Nobody has said anything about {{ $title->title }} yet. You can be the first.</p></div>
                    @endforelse
                </div>
            </section>

            <form id="start" class="panel" method="POST" action="{{ route('store-discussion') }}">
                @csrf
                <h2>Start a discussion</h2>
                <input type="hidden" name="content_id" value="{{ $title->id }}">
                @include('partials.discussion-fields')
                <button type="submit" class="btn btn-primary">Start discussion</button>
            </form>
        </div>

        <aside class="stack">
            <section class="panel" aria-labelledby="rate-title">
                <h2 id="rate-title">{{ $mine ? 'Your rating' : 'Rate it' }}</h2>
                <form method="POST" action="{{ route('titles.rate', ['id' => $title->id]) }}" data-rating>
                    @csrf
                    <fieldset class="rate">
                        <legend class="visually-hidden">Stars for {{ $title->title }}</legend>
                        {{-- Highest first, so the styles can fill every star up to the chosen one. --}}
                        @for ($i = 5; $i >= 1; $i--)
                            <input type="radio" id="star{{ $i }}" name="stars" value="{{ $i }}" required @checked($mine === $i)>
                            <label for="star{{ $i }}" title="{{ $i }} {{ Str::plural('star', $i) }}"><span class="visually-hidden">{{ $i }} {{ Str::plural('star', $i) }}</span><span aria-hidden="true">★</span></label>
                        @endfor
                    </fieldset>
                    @error('stars')
                    <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="btn btn-primary mt-3">{{ $mine ? 'Change rating' : 'Save rating' }}</button>
                </form>
                @if ($mine)
                    <form class="mt-2" method="POST" action="{{ route('titles.unrate', ['id' => $title->id]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger px-0">Remove my rating</button>
                    </form>
                @endif
            </section>

            @if ($people->isNotEmpty())
                <section class="panel" aria-labelledby="people-title">
                    <h2 id="people-title">Cast and crew</h2>
                    <dl class="credits">
                        @foreach ($people as $profession => $workers)
                            <div>
                                <dt>{{ $labels[$profession] ?? $profession }}</dt>
                                <dd>{{ $workers->map(fn ($worker) => "{$worker->first_name} {$worker->last_name}")->implode(', ') }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endif
        </aside>
    </div>

    @if ($similar->isNotEmpty())
        <section aria-labelledby="similar-title">
            <h2 id="similar-title" class="mb-3">More like this</h2>
            <div class="wall">
                @foreach ($similar as $film)
                    @include('partials.film')
                @endforeach
            </div>
        </section>
    @endif
</div>

@include('partials.discussion-dialog')
@endsection
