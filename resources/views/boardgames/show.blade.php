<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boardgame Details</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f5f7fa;
            margin: 40px;
            color: #333;
        }

        h1 {
            margin-bottom: 10px;
        }

        a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            text-decoration: underline;
        }

        .card {
            background-color: #ffffff;
            padding: 24px;
            border-radius: 10px;
            max-width: 500px;
            margin-top: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        p {
            margin-bottom: 14px;
            font-size: 15px;
        }

        strong {
            display: inline-block;
            width: 90px;
            color: #111827;
        }
    </style>
</head>
<body>

<h1>Boardgame Details</h1>
<a href="{{ route('boardgames.index') }}">Back to List</a>

<div class="card">
    <p><strong>Title:</strong> {{ $boardgame->title }}</p>
    <p><strong>Publisher:</strong> {{ $boardgame->publisher }}</p>
    <p><strong>Genre:</strong> {{ $boardgame->genre }}</p>
</div>

</body>
</html>