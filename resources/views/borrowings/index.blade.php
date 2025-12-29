<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrowings List</title>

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
            margin-right: 6px;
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
            vertical-align: middle;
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
            border: none;
            padding: 6px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
        }

        .btn-return {
            background-color: #2563eb;
            color: #ffffff;
        }

        .btn-return:hover {
            background-color: #1d4ed8;
        }

        .btn-delete {
            background-color: #ef4444;
            color: #ffffff;
        }

        .btn-delete:hover {
            background-color: #dc2626;
        }

        td form {
            display: inline;
        }

        .empty {
            text-align: center;
            color: #6b7280;
            padding: 20px;
        }

        .primary-btn {
        display: inline-block;
        background-color: #2563eb;
        color: #ffffff;
        padding: 8px 14px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        margin-top: 8px;
        }

        .primary-btn:hover {
            background-color: #1d4ed8;
            text-decoration: none;
        }

    </style>
</head>
<body>

<a href="{{ route('dashboard') }}" class="back-link">← Back to Dashboard</a>

<h1>Borrowings</h1>

<a href="{{ route('borrowings.create') }}" class="primary-btn">+ Add Borrowing</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Boardgame</th>
            <th>Date Borrowed</th>
            <th>Date Returned</th>
            <th>Status</th>
            <th>Approved By</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($borrowings as $b)
        <tr>
            <td>{{ $b->id }}</td>
            <td>{{ $b->user?->first_name ?? '-' }} {{ $b->user?->last_name ?? '-' }}</td>
            <td>{{ $b->inventory?->boardgame?->title ?? 'N/A' }}</td>

            {{-- Borrow Date --}}
            <td>
                @if($b->borrow_date)
                    {{ $b->borrow_date }}
                @else
                    -
                @endif
            </td>

            {{-- Return Date --}}
            <td>
                @if($b->return_date)
                    {{ $b->return_date }}
                @else
                    @if($b->approval_status === 'Approved')
                        Not returned
                    @else
                        -
                    @endif
                @endif
            </td>

            {{-- Status --}}
            <td>{{ $b->approval_status ?? 'Pending' }}</td>

            {{-- Approved By --}}
            <td>{{ $b->approver?->first_name ?? '-' }} {{ $b->approver?->last_name ?? '' }}</td>

            {{-- Actions --}}
            <td>
                <a href="{{ route('borrowings.show', $b->id) }}">View</a>
                <a href="{{ route('borrowings.edit', $b->id) }}">Edit</a>

                @if($b->approval_status === 'Approved' && !$b->return_date)
                <form action="{{ route('borrowings.return', $b->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-return" onclick="return confirm('Return this boardgame?')">Return</button>
                </form>
                @endif

                <form action="{{ route('borrowings.destroy', $b->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete" onclick="return confirm('Delete this borrowing?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="empty">No borrowings found.</td>
        </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>