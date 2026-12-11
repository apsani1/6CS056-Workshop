<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Detail</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        dt { font-weight: bold; margin-top: 0.75rem; }
        nav a { margin-right: 1rem; }
    </style>
</head>
<body>
    <nav>
        <a href="/students">Students</a>
        <a href="/courses">Courses</a>
    </nav>

    <h1>Course Detail</h1>

    <dl>
        <dt>ID</dt>
        <dd>{{ $course->id }}</dd>

        <dt>Name</dt>
        <dd>{{ $course->name }}</dd>

        <dt>Description</dt>
        <dd>{{ $course->description }}</dd>

        <dt>Duration (weeks)</dt>
        <dd>{{ $course->duration }}</dd>

        <dt>Fee</dt>
        <dd>{{ $course->fee }}</dd>

        <dt>Difficulty</dt>
        <dd>{{ $course->difficulty }}</dd>

        <dt>Active</dt>
        <dd>{{ $course->is_active ? 'Yes' : 'No' }}</dd>
    </dl>

    <p>
        <a href="/courses/{{ $course->id }}/edit">Edit</a>
        <a href="/courses">Back to list</a>
    </p>
</body>
</html>
