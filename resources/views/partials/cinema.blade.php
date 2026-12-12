{{-- What members see: films, discussions, community. Expects $data, $contents, $discussions and $community. --}}
<nav class="views" aria-label="Sections" data-views>
    <a href="#home" class="btn" aria-current="true">Home</a>
    <a href="#discussions" class="btn">Discussions</a>
    <a href="#community" class="btn">Community</a>
</nav>

<div data-view="home">
    <section class="marquee">
        <div class="marquee__text">
            <h2 class="m-0">{{ $data->title }}</h2>
            <p>{{ $data->slogan }}</p>
        </div>
        <img src="{{ asset('images/cinema.jpg') }}" alt="Red seats in an empty cinema">
    </section>

    <div class="wall">
        @foreach ($contents as $content)
            @include('partials.film', ['film' => $content])
        @endforeach
    </div>
</div>

<div data-view="discussions" hidden>
    <div class="bar">
        <h2 class="m-0">{{ $discussions->count() }} discussions</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#discussionModal">Start a discussion</button>
    </div>
    <div class="stack" style="gap: 14px">
        @foreach ($discussions as $discussion)
            @include('partials.discussion', ['withTitle' => true])
        @endforeach
    </div>
</div>

<div data-view="community" hidden>
    @include('partials.community')
</div>

<div class="modal fade" id="discussionModal" tabindex="-1" aria-labelledby="discussionModalTitle" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ route('store-discussion') }}">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title" id="discussionModalTitle">Start a discussion</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="content_id" class="form-label">Movie, series or podcast</label>
                    <select class="form-select" id="content_id" name="content_id" required>
                        <option value="" disabled selected>Choose</option>
                        @foreach ($contents as $content)
                            <option value="{{ $content->id }}">{{ $content->title }}</option>
                        @endforeach
                    </select>
                </div>
                @include('partials.discussion-fields')
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Start discussion</button>
            </div>
        </form>
    </div>
</div>

@include('partials.discussion-dialog')
