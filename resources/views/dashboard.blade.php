<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Welcome to dashboard {{auth()->user()->name}} </h1>
    @if(auth()->user()->hasPermission('create_post'))
        <button type="submit">Create Post</button>
    @endif
    @if(auth()->user()->hasPermission('edit_post'))
        <button type="submit">Edit Post</button>
    @endif
    @if(auth()->user()->hasPermission('delete_post'))
        <button type="submit">Delete Post</button>
    @endif

</body>
</html>
