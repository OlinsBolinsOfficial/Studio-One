<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Studio One CMS</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 640px; margin: 40px auto; padding: 0 16px; }
        input, textarea { width: 100%; padding: 8px; margin: 4px 0 12px; box-sizing: border-box; }
        button { padding: 8px 14px; cursor: pointer; }
        li { margin-bottom: 16px; }
        .error { color: #b00020; }
    </style>
</head>
<body>
    @auth
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            {{ auth()->user()->name }} <button>Log out</button>
        </form>
    @endauth

    @foreach ($errors->all() as $error)
        <p class="error">{{ $error }}</p>
    @endforeach

    @yield('content')
</body>
</html>
