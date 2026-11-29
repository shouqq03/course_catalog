@extends('layouts.app')

@section('title', 'All Courses')

@section('content')

    <div class="page-heading">
        <h1>Explore Our Courses</h1>
        <p>Discover courses and learn something new.</p>
    </div>

    @if($courses->isEmpty())

        <p>No courses available.</p>

    @else

        <div class="course-grid">

            @foreach($courses as $course)

                <x-course-card :course="$course" />

            @endforeach

        </div>

    @endif

@endsection