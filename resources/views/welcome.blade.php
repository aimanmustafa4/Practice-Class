<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<h1>hello laravel</h1>

   @if($allClasses -> isNotEmpty())
   @foreach ($allClasses as $data )
   <ol>
    <li>Class : {{$data -> class_name}}</li>
    <li>Student : {{$data -> student_name}}</li>
    <li>Number : {{$data -> student_number}}</li>
   </ol>

   @endforeach


   @else
   <center>no classes to show</center>
   @endif

</body>
</html>
