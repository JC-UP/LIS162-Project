<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Type</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f5f7fa;
            margin: 40px;
            color: #333;
        }

        .card {
            background: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            max-width: 500px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 15px;
            font-size: 14px;
        }

        h1 {
            margin-bottom: 10px;
        }

        p {
            margin: 6px 0;
        }
    </style>
</head>
<body>

<a href="{{ route('usertypes.index') }}" class="back-link">← Back to List</a>

<div class="card">
    <h1>{{ $usertype->user_type }}</h1>
    <p><strong>ID:</strong> {{ $usertype->id }}</p>
</div>

</body>
</html>