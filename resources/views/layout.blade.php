<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portfolio')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; }
        nav { background: #333; color: white; padding: 10px; margin: -20px -20px 20px -20px; }
        nav a { color: white; text-decoration: none; margin-right: 15px; }
        nav a:hover { text-decoration: underline; }
        .project-card { border: 1px solid #ddd; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .project-image { max-width: 200px; height: auto; border-radius: 3px; }
        .tech-tag { background: #007bff; color: white; padding: 3px 8px; border-radius: 3px; margin: 2px; display: inline-block; font-size: 12px; }
        .featured { border-left: 5px solid #28a745; }
        h1, h2, h3 { color: #333; }
        a { color: #007bff; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .btn { padding: 8px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 3px; display: inline-block; margin: 5px 0; }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <nav>
        <strong>Il Mio Portfolio</strong>
        <a href="{{ route('projects.index') }}">Progetti</a>
        @auth
            <a href="{{ route('admin.projects.index') }}">Admin</a>
            <a href="#" onclick="document.getElementById('logout-form').submit();">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
        @else
            <a href="{{ route('login') }}">Login</a>
        @endauth
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
