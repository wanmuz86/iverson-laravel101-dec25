<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Post</title>
</head>
<body>
    <h1>Blog post</h1>
    <ul>
        <!-- Untuk setiap post -->
        @foreach($posts as $post)
        <li>{{$post->id}} - {{$post->name}} - {{$post->body}}</li>
        @endforeach
    </ul>
</body>
</html>