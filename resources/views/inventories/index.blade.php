<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventories List</title>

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

<h1>Inventories</h1>

<a href="{{ route('inventories.create') }}" class="primary-btn">+ Add New Inventory</a>

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>ID</th>
            <th>Copy Label</th>
            <th>Boardgame</th>
            <th>Availability Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($inventories as $inventory)
        <tr>
            <td>{{ $inventory->id }}</td>
            <td>{{ $inventory->copy_label }}</td>
            <td>{{ $inventory->boardgame->title ?? 'N/A' }}</td>
            <td>{{ $inventory->availability_status }}</td>
            <td>
                <a href="{{ route('inventories.show', $inventory->id) }}">View</a> |
                <a href="{{ route('inventories.edit', $inventory->id) }}">Edit</a> |
                <form action="{{ route('inventories.destroy', $inventory->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Delete this inventory?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>