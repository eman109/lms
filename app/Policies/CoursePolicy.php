<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    public function create(User $user): bool
    {
        return in_array($user->role, ['instructor', 'admin']);
    }

    public function update(User $user, Course $course): bool
    {
        return $user->role === 'admin' || ($user->role === 'instructor' && $course->instructor_id === $user->id);
    }
}