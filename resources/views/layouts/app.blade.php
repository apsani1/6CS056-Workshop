<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — Training Institute</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        table { border-collapse: collapse; width: 100%; margin-top: 1rem; }
        th, td { border: 1px solid #ccc; padding: 0.5rem; text-align: left; }
        th { background: #f0f0f0; }
        .success { color: green; margin-bottom: 1rem; }
        .error { color: red; }
        a { margin-right: 0.5rem; }
        nav a { margin-right: 1rem; }
        label { display: block; margin-top: 0.75rem; }
        input, textarea, select { width: 320px; padding: 0.35rem; }
        button { margin-top: 1rem; }
        dt { font-weight: bold; margin-top: 0.75rem; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('students.index') }}">Students</a>
        <a href="{{ route('courses.index') }}">Courses</a>
    </nav>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @yield('content')
</body>
</html>
