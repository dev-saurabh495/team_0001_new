<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 | Page Not Found - Team 0001</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/x-icon">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0D1B2A;
            color: #fff;
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 20px;
        }

        .container {
            max-width: 550px;
        }

        .code {
            font-size: clamp(90px, 20vw, 150px);
            font-weight: 800;
            color: #D4AF37;
            line-height: 1;
        }

        h1 {
            font-size: 30px;
            margin: 20px 0 12px;
        }

        p {
            color: #b8c1cc;
            line-height: 1.7;
        }

        a {
            display: inline-block;
            margin-top: 30px;
            padding: 13px 28px;
            background: #D4AF37;
            color: #0D1B2A;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
        }

        .brand {
            margin-top: 45px;
            color: #D4AF37;
            letter-spacing: 3px;
        }
    </style>
</head>

<body>
    <main class="container">
        <div class="code">404</div>
        <h1>Page Not Found</h1>
        <p>The page you're looking for doesn't exist, has been moved,
            or is temporarily unavailable.</p>
        <a href="{{ url('/') }}">Back to Home</a>
        <div class="brand">TEAM 0001</div>
    </main>
</body>

</html>