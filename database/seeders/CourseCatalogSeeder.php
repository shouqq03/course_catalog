<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Instructor;

class CourseCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $instructor1 = Instructor::create([
            'name' => 'Noor Ahmad',
            'email' => 'noor@example.com'
        ]);

        $instructor2 = Instructor::create([
            'name' => 'Sara Ali ',
            'email' => 'sara@example.com'
        ]);

        $instructor3 = Instructor::create([
            'name' => 'Nada Mohammad',
            'email' => 'nada@example.com'
        ]);

        $instructor1->courses()->createMany([
            [
                'title' => 'Software Engineering',
                'description' => 'Introduction to software development.'
            ],
            [
                'title' => 'Web Development',
                'description' => 'Learn HTML, CSS and PHP.'
            ],
            [
                'title' => 'Software Testing',
                'description' => 'Introduction to software testing methods.'
            ],
            [
                'title' => 'Database Systems',
                'description' => 'Learn database design and SQL.'
            ]
        ]);

        $instructor2->courses()->createMany([
            [
                'title' => 'Artificial Intelligence',
                'description' => 'Introduction to AI concepts.'
            ],
            [
                'title' => 'Python Programming',
                'description' => 'Learn Python programming basics.'
            ],
            [
                'title' => 'Data Structures',
                'description' => 'Learn common data structures.'
            ]
        ]);

        $instructor3->courses()->createMany([
            [
                'title' => 'Cybersecurity',
                'description' => 'Introduction to information security.'
            ],
            [
                'title' => 'Computer Networks',
                'description' => 'Learn computer networking basics.'
            ],
            [
                'title' => 'Operating Systems',
                'description' => 'Introduction to operating systems.'
            ]
        ]);
    }
}
