<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Profil')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="pastel-nav p-3 fixed-top mt-3">
        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
        <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a>
        <a href="{{ route('skills.index') }}" class="nav-link {{ request()->routeIs('skills.*') ? 'active' : '' }}">Skills</a>
    </nav>

    <div class="container" style="margin-top: 100px;">
        @yield('content')
    </div>

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
   <!-- BACKGROUND MUSIC -->
<audio id="bgMusic" loop>
    <source src="{{ asset('audio/kasih.mp3') }}" type="audio/mpeg">
</audio>

<!-- MUSIC BUTTON -->
<div id="musicBtn" class="music-btn">
    🎵
</div>

<script>
    const music = document.getElementById('bgMusic');
    const btn = document.getElementById('musicBtn');

    let playing = false;

    btn.addEventListener('click', () => {
        if (!playing) {
            music.volume = 0.4;
            music.play();
            btn.classList.add('playing');
            playing = true;
        } else {
            music.pause();
            btn.classList.remove('playing');
            playing = false;
        }
    });
</script>

</body>
</html>