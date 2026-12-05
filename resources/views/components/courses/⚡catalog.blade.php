<?php

use App\Models\Course;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    public string $search = '';

    #[Computed]
    public function courses()
    {
        return Course::query()
            ->where('published', true)
            ->where('title', 'like', '%' . $this->search . '%')
            ->withCount('lessons')
            ->orderBy('title')
            ->get();
    }
};

?>

<div class="mc-page">
    <h1 class="mc-title mb-6">Courses</h1>

    <input
        type="text"
        wire:model.live.debounce.300ms="search"
        placeholder="Search courses..."
        class="mc-input mb-6 w-full"
    >


    @forelse ($this->courses as $course)
        <div wire:key="course-{{ $course->id }}" class="mc-card mb-3 border-l-[3px] border-l-forest p-4">
            <h3 class="font-serif text-lg font-semibold">
                <a href="{{route('courses.show', $course)}}" class="text-ink underline-offset-4 hover:text-forest hover:underline">{{$course->title}}</a>
            </h3>
            <p class="mt-1 text-sm text-muted">{{ $course->description }}</p>
            <small class="mt-2 block text-xs text-muted">{{ $course->lessons_count }} lessons</small>
        </div>
    @empty
        <p class="mc-meta">No courses found.</p>
    @endforelse
</div>
