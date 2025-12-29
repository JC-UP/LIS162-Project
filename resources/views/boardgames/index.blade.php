<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boardgames List</title>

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
            margin: 8px 0 10px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .primary-btn {
            display: inline-block;
            background-color: #2563eb;
            color: #ffffff;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .primary-btn:hover {
            background-color: #1d4ed8;
            text-decoration: none;
        }

        p {
            background-color: #d1fae5;
            color: #065f46;
            padding: 10px 14px;
            border-radius: 6px;
            width: fit-content;
            margin: 15px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-top: 15px;
        }

        thead {
            background-color: #111827;
            color: #ffffff;
        }

        th, td {
            padding: 12px 14px;
            text-align: left;
        }

        th {
            font-size: 14px;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        tbody tr {
            border-bottom: 1px solid #e5e7eb;
        }

        tbody tr:hover {
            background-color: #f9fafb;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        button {
            background-color: #ef4444;
            color: #ffffff;
            border: none;
            padding: 6px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
        }

        button:hover {
            background-color: #dc2626;
        }

        td form {
            display: inline;
        }
    </style>
</head>
<body>

<a href="{{ route('dashboard') }}" class="back-link">← Back to Dashboard</a>

<h1>Boardgames</h1>

<a href="{{ route('boardgames.create') }}" class="primary-btn">+ Add New Boardgame</a>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>Title</th>
            <th>Publisher</th>
            <th>Genre</th>
            <th>Date Created</th>
            <th>Date Updated</th>
            <th>Date Deleted</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($boardgames as $game)
        <tr @if($game->trashed()) style="background-color: #f0f0f0; color: #888;" @endif>
            <td>{{ $game->title }}</td>
            <td>{{ $game->publisher }}</td>
            <td>{{ $game->genre }}</td>
            <td>({{ $game->created_at }})</td>
            <td>({{ $game->updated_at }})</td>
            <td>({{ $game->deleted_at }})</td>
            <td>
                <a href="{{ route('boardgames.show', $game->id) }}">View</a> |
                <a href="{{ route('boardgames.edit', $game->id) }}">Edit</a> |
                <form action="{{ route('boardgames.destroy', $game->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7">No boardgames found.</td>
        </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>