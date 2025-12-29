<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Borrowing</title>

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
            max-width: 600px;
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

<a href="{{ route('borrowings.index') }}" class="back-link">← Back to List</a>

<h1>Borrowing Details</h1>

<div class="card">
    <p><span class="label">User:</span> {{ $borrowing->user->first_name }} {{ $borrowing->user->last_name }}</p>
    <p><span class="label">Boardgame:</span> {{ $borrowing->inventory->boardgame->title ?? 'N/A' }}</p>
    <p><span class="label">Date Borrowed:</span> {{ $borrowing->borrow_date }}</p>
    <p><span class="label">Date Returned:</span> {{ $borrowing->return_date ?? 'Not returned' }}</p>
    <p><span class="label">Approval Status:</span> {{ $borrowing->approval_status }}</p>
    <p><span class="label">Approved By: {{ $borrowing->approvedByUser->first_name ?? '-' }}</p>
</div>

</body>
</html>