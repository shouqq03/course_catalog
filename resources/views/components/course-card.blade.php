@props(['course'])

@php
    $icons = [
        'Software Engineering' => '💻',
        'Web Development' => '🌐',
        'Software Testing' => '🔍',
        'Database Systems' => '🗂️',
        'Artificial Intelligence' => '🤖',
        'Python Programming' => '🐍',
        'Data Structures' => '📊',
        'Cybersecurity' => '🔐',
        'Computer Networks' => '📡',
        'Operating Systems' => '⚙️'
    ];
@endphp

<div class="course-card">

    <div class="course-cover">
        <span class="course-tag">Computer Science</span>

        <div class="course-icon">
            {{ $icons[$course->title] ?? '📚' }}
        </div>
    </div>

    <div class="card-content">

        <h2>{{ $course->title }}</h2>

        <p>{{ $course->description }}</p>

        <div class="instructor">
            <div class="avatar">
                {{ substr($course->instructor->name, 0, 1) }}
            </div>

            <div>
                <small>Instructor</small>
                <span>{{ $course->instructor->name }}</span>
            </div>
        </div>

        <a href="{{ route('courses.show', $course->id) }}" class="btn">
            Explore Course &rarr;
        </a>

    </div>

</div>