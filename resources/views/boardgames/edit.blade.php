<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Boardgame</title>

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

        form {
            background-color: #ffffff;
            padding: 24px;
            border-radius: 10px;
            max-width: 500px;
            margin-top: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }

        input[type="text"] {
            width: 95%;
            padding: 10px 12px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            font-size: 14px;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }

        p {
            margin-bottom: 16px;
        }

        span {
            display: block;
            margin-top: 6px;
            color: #dc2626;
            font-size: 13px;
        }

        button {
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
        }

        button:hover {
            background-color: #1d4ed8;
        }
    </style>
</head>
<body>

<h1>Edit Boardgame</h1>
<a href="{{ route('boardgames.index') }}">Back to List</a>

<form action="{{ route('boardgames.update', $boardgame->id) }}" method="POST">
    @csrf
    @method('PUT')
    <p>
        <label>Title:</label>
        <input type="text" name="title" value="{{ old('title', $boardgame->title) }}">
        @error('title') <span>{{ $message }}</span> @enderror
    </p>
    <p>
        <label>Publisher:</label>
        <input type="text" name="publisher" value="{{ old('publisher', $boardgame->publisher) }}">
        @error('publisher') <span>{{ $message }}</span> @enderror
    </p>
    <p>
        <label>Genre:</label>
        <input type="text" name="genre" value="{{ old('genre', $boardgame->genre) }}">
        @error('genre') <span>{{ $message }}</span> @enderror
    </p>
    <button type="submit">Update Boardgame</button>
</form>

</body>
</html>