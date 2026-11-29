@extends('layouts.app')

@section('title', $course->title)

@section('content')

    <div class="course-details">

        <a href="{{ route('courses.index') }}" class="back-link">
            &larr; Back to Courses
        </a>

        <h1>{{ $course->title }}</h1>

        <h3>Course Description</h3>

        <p>{{ $course->description }}</p>

        <div class="instructor-info">

            <h3>Instructor Information</h3>

            <p>Name: {{ $course->instructor->name }}</p>

            <p>Email: {{ $course->instructor->email }}</p>

        </div>

    </div>

@endsection