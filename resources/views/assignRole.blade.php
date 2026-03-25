<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @foreach($users as $user)
    <p>{{ $user->name }}</p>
    <form method="POST" action="/assign-role">
        @csrf
        <select name="role_id">
            @foreach($roles as $role)
            <option value="{{ $role->id }}">{{ $role->name }}</option>
            @endforeach
        </select>
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <button>Assign Role</button>
    </form>
    @endforeach
</body>
</html>