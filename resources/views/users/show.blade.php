<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Details</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f5f7fa;
            margin: 40px;
        }

        .card {
            background: #fff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            max-width: 700px;
        }
    </style>
</head>
<body>

<a href="{{ route('users.index') }}">← Back to List</a>

<h1>{{ $user->first_name }} {{ $user->last_name }}</h1>

<div class="card">
    <p><strong>Email:</strong> {{ $user->up_mail }}</p>
    <p><strong>User Type:</strong> {{ $user->userType->user_type ?? 'N/A' }}</p>
    <p><strong>Status:</strong> {{ $user->user_status }}</p>

    <p><strong>Borrowings:</strong></p>

    @if($user->borrowings->count())
        <ul>
            @foreach($user->borrowings as $borrow)
                <li>
                    {{ $borrow->inventory->boardgame->title ?? 'N/A' }} —
                    {{ $borrow->borrow_date }} /
                    {{ $borrow->return_date ?? 'Not returned' }} —
                    {{ $borrow->approval_status }}
                </li>
            @endforeach
        </ul>
    @else
        <p>No borrowings yet.</p>
    @endif
</div>

</body>
</html>