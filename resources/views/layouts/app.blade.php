<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<script>
let xp = 0;
function addXP() {
    xp += 10;
    document.getElementById('xp').innerText = xp;
}
</script>

<body>

    <nav class="navbar">
    <div class="nav-container">
        <a href="/" class="logo">Zahwa</a>

        <ul class="nav-menu">
            <li><a href="/" class="nav-link">Home</a></li>
            <li><a href="/project" class="nav-link">Project</a></li>
        </ul>
    </div>
    </nav>


    <hr>

    <!-- INI BAGIAN YANG AKAN DIISI -->
    @yield('content')

    <hr>

    <footer>
        <p>© 2026 Zahwa Portfolio</p>
    </footer>

</body>
</html>
