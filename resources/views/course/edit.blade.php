@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <h1>Edit Course</h1>

    @include('partials.validation-errors')

    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $course->name) }}">

        <label for="description">Description</label>
        <textarea id="description" name="description">{{ old('description', $course->description) }}</textarea>

        <label for="duration">Duration (weeks)</label>
        <input type="number" id="duration" name="duration" min="1" value="{{ old('duration', $course->duration) }}">

        <label for="fee">Fee</label>
        <input type="number" id="fee" name="fee" min="0" step="0.01" value="{{ old('fee', $course->fee) }}">

        <label for="difficulty">Difficulty</label>
        <select id="difficulty" name="difficulty">
            <option value="">-- Select --</option>
            <option value="Easy" {{ old('difficulty', $course->difficulty) === 'Easy' ? 'selected' : '' }}>Easy</option>
            <option value="Medium" {{ old('difficulty', $course->difficulty) === 'Medium' ? 'selected' : '' }}>Medium</option>
            <option value="Hard" {{ old('difficulty', $course->difficulty) === 'Hard' ? 'selected' : '' }}>Hard</option>
        </select>

        <label for="is_active">Active</label>
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $course->is_active ? '1' : '0') == '1' ? 'checked' : '' }}>

        <div>
            <button type="submit">Update Course</button>
            <a href="{{ route('courses.index') }}">Cancel</a>
        </div>
    </form>
@endsection
