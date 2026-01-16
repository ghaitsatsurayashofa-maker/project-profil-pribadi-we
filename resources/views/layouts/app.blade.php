<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Profil')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav class="pastel-nav p-3">
    <a href="{{ route('home') }}" class="nav-link">Home</a>
    <a href="#about" class="nav-link">About</a>
    <a href="{{ route('skills.index') }}" class="nav-link">Skills</a>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

@yield('scripts')
</body>
</html>