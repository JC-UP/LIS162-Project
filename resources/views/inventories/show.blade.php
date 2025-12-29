<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Inventory</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f5f7fa;
            margin: 40px;
            color: #333;
        }

        a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            text-decoration: underline;
        }

        h1 {
            margin-bottom: 10px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .card {
            background-color: #ffffff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            max-width: 500px;
        }

        .card p {
            margin: 10px 0;
            font-size: 15px;
        }

        .label {
            font-weight: 600;
        }
    </style>
</head>
<body>

<a href="{{ route('inventories.index') }}" class="back-link">← Back to List</a>

<h1>{{ $inventory->copy_label }}</h1>

<div class="card">
    <p><span class="label">Boardgame:</span> {{ $inventory->boardgame->title ?? 'N/A' }}</p>
    <p><span class="label">Status:</span> {{ $inventory->availability_status }}</p>
</div>

</body>
</html>