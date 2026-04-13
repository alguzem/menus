<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menus Project</title>

    <style>
        body { font-family: Arial; margin: 0; }

        nav {
            background: #333;
            padding: 10px;
        }

        nav a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
            padding: 5px 10px;
        }

        .active {
            background: yellow;
            color: black;
        }

        .container {
            padding: 20px;
        }

        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>

<body>

<!-- MENU -->
<nav>
    <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
    <a href="/photos" class="{{ request()->is('photos') ? 'active' : '' }}">Photos</a>
    <a href="/contact" class="{{ request()->is('contact') ? 'active' : '' }}">Contact</a>
</nav>

<!-- CONTENIDO DINÁMICO -->
<div class="container">
    @yield('content')
</div>

<!-- FOOTER -->
<footer>
    <p>Developed by:   Emmanuel</p>
</footer>

</body>
</html>