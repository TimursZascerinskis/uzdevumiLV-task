index.blade.php file content

{{-- display a list of comments in laravel blade view --}}

<!DOCTYPE html>
<html>
<head>
    <title></title>
</head>
<body>




  @foreach($comments as $comment)
    {{$comment->title}}
  @endforeach


</body>
</html>

{{-- create a link back to create form --}}