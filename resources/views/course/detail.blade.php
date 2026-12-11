@extends('layouts.app')

@section('title', 'Course Detail')

@section('content')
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
        <a href="{{ route('courses.edit', $course) }}">Edit</a>
        <a href="{{ route('courses.index') }}">Back to list</a>
    </p>
@endsection
