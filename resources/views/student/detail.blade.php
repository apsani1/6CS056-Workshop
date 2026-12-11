@extends('layouts.app')

@section('title', 'Student Detail')

@section('content')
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
        <dd>{{ $student->date_of_birth?->format('Y-m-d') ?? '—' }}</dd>

        <dt>Age</dt>
        <dd>{{ $student->age ?? '—' }}</dd>
    </dl>

    <p>
        <a href="{{ route('students.edit', $student) }}">Edit</a>
        <a href="{{ route('students.index') }}">Back to list</a>
    </p>
@endsection
