<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>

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

        a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            text-decoration: underline;
        }

        .card {
            background: #fff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            max-width: 600px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 4px;
        }

        input, select {
            width: 95%;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #d1d5db;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
        }

        .btn-primary {
            background-color: #2563eb;
            color: #fff;
            padding: 10px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
        }
    </style>
</head>
<body>

<a href="{{ route('users.index') }}">← Back to List</a>
<h1>Edit User</h1>

<div class="card">
    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}">
        </div>

        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}">
        </div>

        <div class="form-group">
            <label>Email (UP Mail)</label>
            <input type="email" name="up_mail" value="{{ old('up_mail', $user->up_mail) }}">
        </div>

        <div class="form-group">
            <label>Password (leave blank if no change)</label>
            <input type="password" name="password">
        </div>

        <div class="form-group">
            <label>User Type</label>
            <select name="user_type_id">
                @foreach($usertypes as $type)
                    <option value="{{ $type->id }}" {{ $user->user_type_id == $type->id ? 'selected' : '' }}>
                        {{ $type->user_type }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="user_status">
                <option value="Active" {{ $user->user_status == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ $user->user_status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button class="btn-primary" type="submit">Update User</button>
    </form>
</div>

</body>
</html>