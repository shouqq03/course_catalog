# Course Catalog

#About the Project

This is a simple course catalog website developed using Laravel. Students can browse available courses, view their details, and see who teaches each course.

## Features

* View all available courses.
* View course details and instructor information.
* Reusable course cards.
* Responsive website design.

## Technologies Used

* Laravel 12
* PHP
* SQLite
* Blade
* HTML and CSS

## How to Run the Project

1. Download or clone the project.
2. Open the project folder in the terminal.
3. Install the dependencies:
    composer install
4. Create the environment file:
    copy .env.example .env
5. Generate the application key:
    php artisan key:generate
6. Create an empty file called database.sqlite inside the database folder and make sure DB_CONNECTION=sqlite is set in the .env file.
7. Run the migrations and seeder:
    php artisan migrate --seed
8. Start the server:
    php artisan serve
9. Open http://127.0.0.1:8000/courses in your browser.

## Database

The database contains three instructors and ten courses after seeding. Each instructor can teach multiple courses, and each course belongs to one instructor.

## Laravel Request Lifecycle

[When a user opens the sourses page Laravel will receives the request and sends it to the correct controller through the route. The controller uses the model to get the data from the database. Then the data is passed to the Blade view, and the page is displayed to the user.]

## AI Usage

ChatGPT was used to help with coding, project setup, and troubleshooting.