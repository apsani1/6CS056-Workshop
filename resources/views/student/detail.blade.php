<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Detail</title>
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

    <h1>Student Detail</h1>

    <dl>
        <dt>ID</dt>
        <dd>{{ $student->id }}</dd>

        <dt>Name</dt>
        <dd>{{ $student->name }}</dd>

        <dt>Email</dt>
        <dd>{{ $student->email }}</dd>

        <dt>Phone</dt>
        <dd>{{ $student->phone }}</dd>

        <dt>Address</dt>
        <dd>{{ $student->address ?? '—' }}</dd>

        <dt>Date of Birth</dt>
        <dd>{{ $student->date_of_birth ?? '—' }}</dd>
    </dl>

    <p>
        <a href="/students/{{ $student->id }}/edit">Edit</a>
        <a href="/students">Back to list</a>
    </p>
</body>
</html>
