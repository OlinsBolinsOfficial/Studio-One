<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portfolio CMS</title>
    <style>
        :root {
            --bg: #fafafa; --card: #ffffff; --text: #18181b; --muted: #71717a;
            --line: #e4e4e7; --accent: #18181b; --accent-text: #ffffff; --danger: #b91c1c;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #0b0b0c; --card: #151517; --text: #f4f4f5; --muted: #a1a1aa;
                --line: #27272a; --accent: #f4f4f5; --accent-text: #18181b; --danger: #f87171;
            }
        }
        * { box-sizing: border-box; }
        body {
            margin: 0; background: var(--bg); color: var(--text);
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif; line-height: 1.5;
        }
        .top {
            display: flex; justify-content: space-between; align-items: center;
            max-width: 640px; margin: 0 auto; padding: 20px 20px 0;
            font-size: 14px; color: var(--muted);
        }
        .top form { margin: 0; }
        main { max-width: 640px; margin: 0 auto; padding: 32px 20px 64px; }
        .auth { max-width: 360px; margin: 12vh auto 0; }
        h1 { font-size: 24px; font-weight: 600; margin: 0 0 24px; letter-spacing: -0.01em; }
        label { display: block; font-size: 14px; color: var(--muted); margin-bottom: 16px; }
        input, textarea {
            display: block; width: 100%; margin-top: 6px; padding: 10px 12px;
            font: inherit; color: var(--text); background: var(--card);
            border: 1px solid var(--line); border-radius: 8px;
        }
        input:focus, textarea:focus { outline: none; border-color: var(--muted); }
        button, .button {
            display: inline-block; padding: 10px 16px; font: inherit; font-size: 14px;
            color: var(--accent-text); background: var(--accent);
            border: 1px solid var(--accent); border-radius: 8px; cursor: pointer; text-decoration: none;
        }
        button.ghost, .ghost {
            color: var(--muted); background: transparent; border-color: var(--line);
        }
        button.link { padding: 0; border: 0; background: none; color: var(--muted); font-size: 14px; }
        button.link:hover, a:hover { color: var(--text); }
        a { color: var(--muted); }
        .auth button { width: 100%; }
        .head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .head h1 { margin: 0; }
        .card { background: var(--card); border: 1px solid var(--line); border-radius: 12px; padding: 16px 20px; margin-bottom: 12px; }
        .card h2 { font-size: 16px; font-weight: 600; margin: 0 0 4px; }
        .card p { margin: 0 0 12px; color: var(--muted); font-size: 14px; }
        .actions { display: flex; gap: 16px; align-items: center; font-size: 14px; }
        .actions form { margin: 0; }
        .danger { color: var(--danger) !important; }
        .error { color: var(--danger); font-size: 14px; margin: 0 0 16px; }
        .empty { color: var(--muted); text-align: center; padding: 32px 0; }
        .row { display: flex; gap: 12px; align-items: center; }
    </style>
</head>
<body>
    @auth
        <div class="top">
            <span>{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="link">Log out</button>
            </form>
        </div>
    @endauth

    <main>
        @foreach ($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach

        @yield('content')
    </main>
</body>
</html>
