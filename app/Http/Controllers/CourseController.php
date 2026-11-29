<?php

namespace App\Http\Controllers;

use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('instructor')->get();

        return view('courses.index', compact('courses'));
    }

    public function show($id)
    {
        $course = Course::with('instructor')->findOrFail($id);

        return view('courses.show', compact('course'));
    }
}
