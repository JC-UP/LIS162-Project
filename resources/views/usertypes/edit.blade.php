<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User Type</title>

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

        .back-link {
            display: inline-block;
            margin-bottom: 15px;
            font-size: 14px;
        }

        form {
            background: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            max-width: 500px;
        }

        label {
            display: block;
            font-weight: 500;
            margin-bottom: 6px;
        }

        input {
            width: 95%;
            padding: 8px 10px;
            margin-bottom: 12px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
        }

        button {
            background-color: #2563eb;
            color: #fff;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
        }

        button:hover {
            background-color: #1d4ed8;
        }
    </style>
</head>
<body>

<a href="{{ route('usertypes.index') }}" class="back-link">← Back to List</a>

<h1>Edit User Type</h1>

<form action="{{ route('usertypes.update', $usertype->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>User Type</label>
    <input type="text" name="user_type" value="{{ old('user_type', $usertype->user_type) }}">
    @error('user_type') <span>{{ $message }}</span> @enderror

    <button type="submit">Update</button>
</form>

</body>
</html>