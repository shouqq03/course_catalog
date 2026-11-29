<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Course Catalog')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <header>
        <nav>
            <a href="{{ route('courses.index') }}" class="logo">
                Course Catalog
            </a>

            <a href="{{ route('courses.index') }}">
                All Courses
            </a>
        </nav>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer>
        <p>Course Catalog | Laravel Project</p>
    </footer>

</body>
</html>