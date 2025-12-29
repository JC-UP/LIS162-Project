<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Inventory</title>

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

        form {
            background-color: #ffffff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            max-width: 500px;
        }

        label {
            font-weight: 600;
            display: block;
            margin-bottom: 6px;
        }

        input, select {
            width: 95%;
            padding: 8px 10px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            margin-bottom: 6px;
        }

        p {
            margin-bottom: 14px;
        }

        span {
            color: #dc2626;
            font-size: 13px;
        }

        button {
            background-color: #2563eb;
            color: #ffffff;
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

<a href="{{ route('inventories.index') }}" class="back-link">← Back to List</a>

<h1>Edit Inventory</h1>

<form action="{{ route('inventories.update', $inventory->id) }}" method="POST">
    @csrf
    @method('PUT')

    <p>
        <label>Copy Label:</label>
        <input type="text" name="copy_label" value="{{ old('copy_label', $inventory->copy_label) }}">
        @error('copy_label') <span>{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Boardgame:</label>
        <select name="boardgame_id">
            @foreach($boardgames as $bg)
                <option value="{{ $bg->id }}" {{ $inventory->boardgame_id == $bg->id ? 'selected' : '' }}>
                    {{ $bg->title }}
                </option>
            @endforeach
        </select>
    </p>

    <p>
        <label>Availability Status:</label>
        <select name="availability_status">
            <option value="Available" {{ $inventory->availability_status == 'Available' ? 'selected' : '' }}>Available</option>
            <option value="Borrowed" {{ $inventory->availability_status == 'Borrowed' ? 'selected' : '' }}>Borrowed</option>
            <option value="Lost" {{ $inventory->availability_status == 'Lost' ? 'selected' : '' }}>Lost</option>
        </select>
    </p>

    <button type="submit">Update</button>
</form>

</body>
</html>