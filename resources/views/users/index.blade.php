<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>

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
            text-decoration: none;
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
            margin-top: 10px;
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
    </style>
</head>
<body>

<a href="{{ route('dashboard') }}" class="back-link">← Back to Dashboard</a>

<h1>Users</h1>
<a href="{{ route('users.create') }}" class="primary-btn">+ Add New User</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>User Type</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->first_name }} {{ $user->last_name }}</td>
            <td>{{ $user->up_mail }}</td>
            <td>{{ $user->userType->user_type ?? 'N/A' }}</td>
            <td>{{ $user->user_status }}</td>
            <td>
                <a href="{{ route('users.show', $user->id) }}">View</a> |
                <a href="{{ route('users.edit', $user->id) }}">Edit</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>