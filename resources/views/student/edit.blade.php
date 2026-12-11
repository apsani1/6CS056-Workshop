<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        label { display: block; margin-top: 0.75rem; }
        input, textarea { width: 320px; padding: 0.35rem; }
        .error { color: red; }
        button { margin-top: 1rem; }
        nav a { margin-right: 1rem; }
    </style>
</head>
<body>
    <nav>
        <a href="/students">Students</a>
        <a href="/courses">Courses</a>
    </nav>

    <h1>Edit Student</h1>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/students/{{ $student->id }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $student->name) }}">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $student->email) }}">

        <label for="phone">Phone</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $student->phone) }}">

        <label for="address">Address</label>
        <textarea id="address" name="address">{{ old('address', $student->address) }}</textarea>

        <label for="date_of_birth">Date of Birth</label>
        <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth) }}">

        <div>
            <button type="submit">Update Student</button>
            <a href="/students">Cancel</a>
        </div>
    </form>
</body>
</html>
