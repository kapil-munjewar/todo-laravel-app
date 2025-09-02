<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="{{asset('assets\css\bootstrap.min.css')}}" rel="stylesheet">
    @yield("style")
    <title>@yield("title", "ToDo List")</title>
  </head>
  <body class="text-center">

    @yield("content")

    <script src="{{asset('assets\js\bootstrap.min.js')}}"></script>

  </body>
</html>