<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permissions</title>
</head>
<body>
    <h1>Assign Permissions to Users</h1>
    @foreach($users as $user)
    <p>{{ $user->name }}</p>
    <form method="POST" action="/assign-permission">
        @csrf
        <select name="permission_id">
            @foreach($permissions as $permission)
            <option value="{{ $permission->id }}">{{ $permission->name }}</option>
            @endforeach
        </select>
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <button>Assign Permission</button>
    </form>
    @endforeach
</body>
</html>
