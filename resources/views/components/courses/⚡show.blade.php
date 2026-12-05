<?php

use App\Models\Course;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    public Course $course;

    public function mount(Course $course)
    {
        abort_unless(
            $course->published || auth()->user()->can('update', $course),
            404
        );

        $this->course = $course;
    }

    #[Computed]
    public function lessons()
    {
        return $this->course->lessons()->orderBy('position')->get();
    }

    #[Computed]
    public function isEnrolled(): bool
    {
        return auth()->user()->enrolledCourses()->whereKey($this->course->id)->exists();
    }

    #[Computed]
    public function completedIds(): array
    {
        return auth()->user()->completedLessons()->pluck('lessons.id')->all();
    }

    #[Computed]
    public function progress(): int
    {
        $total = $this->lessons->count();

        if ($total === 0) {
            return 0;
        }

        $done = $this->lessons->whereIn('id', $this->completedIds)->count();

        return (int) round($done / $total * 100);
    }

    public function enroll()
    {
        auth()->user()->enrolledCourses()->syncWithoutDetaching([$this->course->id]);
    }

    public function unenroll()
    {
        $user = auth()->user();

        $user->enrolledCourses()->detach($this->course->id);
        $user->completedLessons()->detach($this->course->lessons()->pluck('id'));
    }



    public function toggleLesson(int $lessonId)
    {
        abort_unless($this->isEnrolled, 403);
        abort_unless($this->lessons->contains('id', $lessonId), 404);

        auth()->user()->completedLessons()->toggle($lessonId);
    }
};
?>

<div class="mc-page">
    <a href="{{ route('courses.index') }}" class="mc-back">← All courses</a>

    <h1 class="mc-title mt-4">{{ $course->title }}</h1>
    <p class="mt-4 mb-6 text-muted">{{ $course->description }}</p>

    @if ($this->isEnrolled)
        <div class="mc-card mb-8 p-4">
            <p class="mb-2 text-sm font-medium">{{ $this->progress }}% complete</p>
            <div class="mc-track">
                <div class="mc-bar" style="width: {{ $this->progress }}%"></div>
            </div>
            <button wire:click="unenroll" wire:confirm="Unenroll from this course?" class="mc-link-quiet mt-3 text-sm">
                Unenroll
            </button>
        </div>
    @else
        <button wire:click="enroll" class="mc-btn mb-8">
            Enroll
        </button>
    @endif

    <h2 class="mc-subtitle mb-3">Lessons</h2>

    @foreach ($this->lessons as $lesson)
        <div wire:key="lesson-{{ $lesson->id }}" class="mc-card mb-2 flex flex-wrap items-center justify-between gap-x-4 gap-y-2 px-4 py-3">
            <span class="min-w-48 flex-1"><span class="mr-1 text-muted tabular-nums">{{ $lesson->position }}.</span> {{ $lesson->title }}</span>

            @if ($this->isEnrolled)
                <div class="flex shrink-0 items-center gap-4 text-sm">
                    @if ($lesson->video_url)
                        <a href="{{ $lesson->video_url }}" target="_blank" rel="noopener" class="mc-link">Watch</a>
                    @endif

                    <button wire:click="toggleLesson({{ $lesson->id }})" @class(['cursor-pointer', 'font-medium text-forest' => in_array($lesson->id, $this->completedIds), 'mc-link' => ! in_array($lesson->id, $this->completedIds)])>
                        {{ in_array($lesson->id, $this->completedIds) ? '✓ Completed' : 'Mark complete' }}
                    </button>
                </div>
            @endif
        </div>
    @endforeach
</div>