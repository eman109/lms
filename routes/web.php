<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::redirect('dashboard', 'courses')->name('dashboard');Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::livewire('courses', 'courses.catalog')->name('courses.index');
    Route::livewire('courses/{course}', 'courses.show')->name('courses.show');
    Route::livewire('instructor/courses', 'instructor.courses')->name('instructor.courses');
    Route::livewire('instructor/courses/{course}/lessons', 'instructor.lessons')->name('instructor.lessons');
    Route::livewire('admin/users', 'admin.users')->name('admin.users');Route::livewire('admin/users', 'admin.users')->name('admin.users');
});

require __DIR__.'/settings.php';
