<nav class="site-nav" aria-label="Main">
    <a class="brand" href="{{ Auth::check() ? route('home') : route('login') }}">@include('partials.eye') Kine Moe</a>
    <ul>
        @guest
            <li><a href="{{ route('login') }}">Log in</a></li>
            <li><a href="{{ route('register') }}">Create account</a></li>
        @else
            <li><a href="{{ route('home') }}">Films</a></li>
            <li><a href="{{ route('home') }}#discussions">Discussions</a></li>
            <li><a href="{{ route('home') }}#community">Community</a></li>
            @if (Auth::user()->isAdmin())
                <li><a href="{{ route('dashboard') }}">Admin panel</a></li>
            @endif
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Log out</button>
                </form>
            </li>
        @endguest
    </ul>
</nav>
