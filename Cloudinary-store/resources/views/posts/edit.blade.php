<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit</title>
</head>
<body>
    <h1>Edit Product</h1>
    <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <h1>Edit Product</h1>

        <input type="text" name="title" placeholder="title" value="{{ $post->title }}">
        <input type="text" name="command" placeholder="command" value="{{ $post->command }}">
        <input type="file" name="image"><br>

        <img src="{{ $post->image_url }}" width="100" alt="{{ $post->title }}">

        <button type="submit">Update</button>
    </form>
</body>
</html>