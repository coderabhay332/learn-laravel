<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0f0f0f;
            color: #fff;
        }
        .card {
            background: #1a1a1a;
            padding: 2.5rem;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
        }
        h1 { font-size: 1.75rem; margin-bottom: 1.5rem; }
        label {
            display: block;
            font-size: 0.875rem;
            color: #aaa;
            margin-bottom: 0.4rem;
        }
        input {
            width: 100%;
            padding: 0.7rem 1rem;
            border-radius: 8px;
            border: 1px solid #333;
            background: #0f0f0f;
            color: #fff;
            font-size: 1rem;
            margin-bottom: 1.25rem;
        }
        input:focus { outline: none; border-color: #e44d26; }
        .btn {
            width: 100%;
            padding: 0.75rem;
            border-radius: 8px;
            border: none;
            background: #e44d26;
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .btn:hover { opacity: 0.85; }
        .footer {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.875rem;
            color: #888;
        }
        .footer a { color: #e44d26; text-decoration: none; }
        .back { display: block; text-align: center; margin-top: 1rem; color: #666; text-decoration: none; font-size: 0.875rem; }
        .back:hover { color: #fff; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Sign Up</h1>

        {{-- Show validation errors — like displaying express-validator errors --}}
        @if ($errors->any())
            <ul style="color: #ff6b6b; font-size: 0.85rem; margin-bottom: 1rem; list-style: none;">
                @foreach ($errors->all() as $error)
                    <li>⚠ {{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="/register">
            @csrf
            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="John Doe" value="{{ old('name') }}" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="you@example.com" value="{{ old('email') }}" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>

            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required>

            <button type="submit" class="btn">Sign Up</button>
        </form>
        <p class="footer">Already have an account? <a href="/login">Log in</a></p>
        <a href="/" class="back">← Back to home</a>
    </div>
</body>
</html>
