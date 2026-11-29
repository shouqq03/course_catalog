@extends('layouts.app')

@section('title', 'All Courses')

@section('content')

    <section class="hero">

        <span class="hero-label">LEARN • EXPLORE • GROW</span>

        <h1>Explore your next <br>
            <span>learning journey.</span>
        </h1>

        <p>Discover new skills and explore our collection of courses.</p>

        <div class="hero-stats">
            <div>
                <strong>{{ $courses->count() }}</strong>
                <span>Available Courses</span>
            </div>

            <div>
                <strong>{{ $courses->pluck('instructor_id')->unique()->count() }}</strong>
                <span>Instructors</span>
            </div>
        </div>

    </section>

    <div class="section-heading">
        <h2>Discover Courses</h2>
        <p>Find something that interests you.</p>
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