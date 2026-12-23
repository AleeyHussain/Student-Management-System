<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') — Student Management System</title>
    <style>
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; box-sizing: border-box; background: #173f3a; font-family: system-ui, sans-serif; text-align: center; }
        .card { max-width: 420px; background: #fff; color: #173f3a; padding: 40px 32px; border-radius: 20px; border-top: 6px solid #ffcc4d; }
        h1 { margin: 0; font-size: 72px; }
        a { display: inline-block; margin-top: 12px; padding: 11px 26px; border-radius: 999px; background: #ffcc4d; color: #173f3a; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>
    <main class="card">
        <h1>@yield('code')</h1>
        <h2>@yield('title')</h2>
        <p>@yield('message')</p>
        <a href="{{ url('/') }}">Back to home</a>
    </main>
</body>
</html>
