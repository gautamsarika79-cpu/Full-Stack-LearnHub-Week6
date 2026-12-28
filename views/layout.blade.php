<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="LearnHub provides courses, study materials and educational resources for students.">

    <title>@yield('title', 'LearnHub | Student Learning Platform')</title>

    <link rel="stylesheet" href="style.css?v=3">
    @yield('head')
</head>

<body>

    @include('partials.header')

    @yield('content')

    @include('partials.footer')

</body>

</html>