<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Types</title>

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
            margin-bottom: 15px;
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
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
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
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        tbody tr {
            border-bottom: 1px solid #e5e7eb;
        }

        tbody tr:hover {
            background-color: #f9fafb;
        }

        button {
            background-color: #ef4444;
            color: #fff;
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

<h1>User Types</h1>

<a href="{{ route('usertypes.create') }}" class="primary-btn">+ Add New User Type</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>User Type</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($usertypes as $type)
        <tr>
            <td>{{ $type->id }}</td>
            <td>{{ $type->user_type }}</td>
            <td>
                <a href="{{ route('usertypes.show', $type->id) }}">View</a> |
                <a href="{{ route('usertypes.edit', $type->id) }}">Edit</a> |
                <form action="{{ route('usertypes.destroy', $type->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Delete this user type?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>