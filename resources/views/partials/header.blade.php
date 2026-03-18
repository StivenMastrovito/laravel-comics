<header>
    <img src=" {{Vite::asset('resources/img/dc-logo.png') }}" alt="">
    <nav>
        <a href="{{route('home')}}" class="{{ request()->routeIs('home') ? 'active' : '' }}">HOME</a>
        <a href="{{ route('comics')}}" class="{{ request()->routeIs('comics') ? 'active' : '' }}">FUMETTI</a>
        <a href="">LINK</a>
        <a href="">LINK</a>
    </nav>
</header>