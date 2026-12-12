<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.head')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('scripts')
</head>

@php
    $menu = [
        'Overview' => [
            'Dashboard' => ['dashboard'],
            'Analytics' => ['view-analytics'],
            'Page view' => ['dashboard-home'],
        ],
        'Content' => [
            'Add content' => ['contents.create-content'],
            'Movies' => ['movies.view-movies', 'movies.*'],
            'Series' => ['series.view-series', 'series.*'],
            'Podcasts' => ['podcasts.view-podcasts', 'podcasts.*'],
        ],
        'People' => [
            'All users' => ['users.view-users'],
            'Viewers' => ['users.view-regular-users'],
            'Artists' => ['users.view-artist-users'],
            'Cast and crew' => ['workers.view-workers', 'workers.*'],
        ],
        'Lists' => [
            'Genres' => ['categories.view-categories', 'categories.*'],
            'Professions' => ['professions.view-professions', 'professions.*'],
            'Cultures' => ['cultures.view-cultures', 'cultures.*'],
            'Interests' => ['interests.view-interests', 'interests.*'],
        ],
        'Settings' => [
            'Site settings' => ['page-settings'],
            'Your profile' => ['/user-profile'],
        ],
    ];
@endphp

<body>
    <div class="shell">
        <nav class="side" aria-label="Main">
            <a class="brand" href="{{ route('dashboard') }}">@include('partials.eye') Kine Moe</a>
            @foreach ($menu as $group => $links)
                <h2>{{ $group }}</h2>
                <ul>
                    @foreach ($links as $label => $names)
                        <li><a href="{{ route($names[0]) }}" @if (request()->routeIs(...$names)) aria-current="page" @endif>{{ $label }}</a></li>
                    @endforeach
                </ul>
            @endforeach
        </nav>

        <main class="main">
            <header class="top">
                <h1>@yield('title')</h1>
                <div class="top__side">
                    <button type="button" class="btn btn-secondary menu-btn" aria-expanded="false">Menu</button>
                    <div class="dropdown account">
                        <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="face" aria-hidden="true">{{ mb_strtoupper(mb_substr(Auth::user()->username, 0, 1)) }}</span>
                            {{ Auth::user()->username }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('/user-profile') }}">Your profile</a></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Log out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="status">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>
</body>

</html>
