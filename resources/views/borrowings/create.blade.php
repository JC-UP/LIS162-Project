<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Borrowing</title>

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
            max-width: 600px;
        }

        label {
            font-weight: 600;
            display: block;
            margin-bottom: 6px;
        }

        input, select {
            width: 100%;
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

<a href="{{ route('borrowings.index') }}" class="back-link">← Back to List</a>

<h1>Add Borrowing</h1>

<form action="{{ route('borrowings.store') }}" method="POST">
    @csrf

    <p>
        <label>User:</label>
        <select name="user_id">
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->first_name }} {{ $user->last_name }}</option>
            @endforeach
        </select>
    </p>

    <p>
        <label>Inventory (Boardgame Copy):</label>
        <select name="inventory_id">
            @foreach($inventories as $inv)
                <option value="{{ $inv->id }}">
                    {{ $inv->copy_label }} ({{ $inv->boardgame->title ?? 'N/A' }})
                </option>
            @endforeach
        </select>
    </p>

    <p>
        <label>Borrow Date:</label>
        <input type="date" name="borrow_date" value="{{ old('borrow_date') }}">
        @error('borrow_date') <span>{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Return Date (optional):</label>
        <input type="date" name="return_date" value="{{ old('return_date') }}">
    </p>

    <p>
        <label>Approval Status:</label>
        <select name="approval_status">
            <option value="Pending">Pending</option>
            <option value="Approved">Approved</option>
            <option value="Rejected">Rejected</option>
        </select>
    </p>

    <p>
        <label>Approved By (optional):</label>
        <select name="approved_by">
            <option value="">- None -</option>
            @foreach($users as $admin)
                <option value="{{ $admin->id }}">{{ $admin->first_name }} {{ $admin->last_name }}</option>
            @endforeach
        </select>
    </p>

    <button type="submit">Save</button>
</form>

</body>
</html>