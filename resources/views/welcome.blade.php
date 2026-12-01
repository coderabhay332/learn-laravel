<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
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
        .container {
            text-align: center;
        }
        h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        p {
            color: #888;
            margin-bottom: 2rem;
        }
        .buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        .btn {
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            transition: opacity 0.2s;
        }
        .btn:hover { opacity: 0.85; }
        .btn-login {
            background: transparent;
            border: 2px solid #fff;
            color: #fff;
        }
        .btn-signup {
            background: #e44d26;
            border: 2px solid #e44d26;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Hey there 👋</h1>
        <p>Welcome to Learn Laravel</p>
        <div class="buttons">
            <a href="/login" class="btn btn-login">Log In</a>
            <a href="/register" class="btn btn-signup">Sign Up</a>
        </div>
    </div>
</body>
</html>