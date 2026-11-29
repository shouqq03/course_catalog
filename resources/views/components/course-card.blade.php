@props(['course'])

<div class="course-card">

    <h2>{{ $course->title }}</h2>

    <p>{{ $course->description }}</p>

    <p class="instructor">
        Instructor: {{ $course->instructor->name }}
    </p>

    <a href="{{ route('courses.show', $course->id) }}" class="btn">
        View Details
    </a>

</div>