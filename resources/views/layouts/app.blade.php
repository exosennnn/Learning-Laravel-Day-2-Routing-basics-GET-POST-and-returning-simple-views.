<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My First Laravel App</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #121212; color: white; padding: 40px; line-height: 1.6; }
        nav { background: #1f1f1f; padding: 20px; border-radius: 10px; margin-bottom: 30px; display: flex; gap: 20px; border: 1px solid #333; }
        nav a { color: #ff2d20; text-decoration: none; font-weight: bold; transition: 0.3s; }
        nav a:hover { color: #ffffff; }
        .container { background: #1f1f1f; padding: 30px; border-radius: 10px; border: 1px solid #333; min-height: 200px; }
        .status-bar { color: #888; font-size: 0.8rem; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; }
        footer { margin-top: 40px; color: #555; border-top: 1px solid #333; padding-top: 20px; }
    </style>
</head>
<body>

    <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/contact">Contact</a>
    </nav>

    <div class="container">
        <div class="status-bar">
            Status: @yield('status', 'Online') 
        </div>

        @yield('content')
    </div>

    <footer>
        &copy; 2026 - Built with ❤️ by Exosen
    </footer>

</body>
</html>