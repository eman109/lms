# MyCampus

**Your campus, wherever you learn.**

A simple learning management system built with Laravel. Instructors create courses and lessons, students enroll and track their progress, and admins manage user roles.

![Home page](docs/screenshots/home.png)

## Features

- **Students:** browse and search courses, enroll, mark lessons as complete and see their progress
- **Instructors:** create, edit, publish and delete courses, and add, edit and delete lessons
- **Admins:** everything instructors can do, plus changing user roles

## Screenshots

![Courses](docs/screenshots/courses.png)
![Course page](docs/screenshots/course.png)
![My courses](docs/screenshots/my-courses.png)
![Lessons](docs/screenshots/lessons.png)
![Users](docs/screenshots/users.png)

## Built with

Laravel, Livewire, Flux, Tailwind CSS, Fortify, Pest, SQLite

## Run it locally

```bash
git clone https://github.com/eman109/lms.git
cd lms
composer run setup
php artisan db:seed
composer run dev
```

Open http://localhost:8000.

### Test accounts

The password for all of them is `password`.

| Role | Email |
|---|---|
| Admin | admin@lms.test |
| Instructor | instructor@lms.test |
| Student | student@lms.test |

On the live demo, only the instructor and student accounts are available.

## Tests

```bash
php artisan test
```
