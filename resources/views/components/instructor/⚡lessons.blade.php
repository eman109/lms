<?php

use App\Models\Course;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    public Course $course;

    #[Validate('required|string|max:255')]
    public string $title = '';

    #[Validate('nullable|url|max:500')]
    public string $video_url = '';

    public function mount(Course $course)
    {
        Gate::authorize('update', $course);

        $this->course = $course;
    }

    #[Computed]
    public function lessons()
    {
        return $this->course->lessons()->orderBy('position')->get();
    }

    public function save()
    {
        Gate::authorize('update', $this->course);
        $this->validate();

        $this->course->lessons()->create([
            'title' => $this->title,
            'video_url' => $this->video_url ?: null,
            'position' => ($this->course->lessons()->max('position') ?? 0) + 1,
        ]);

        $this->reset('title', 'video_url');
    }

    public function delete(int $lessonId)
    {
        Gate::authorize('update', $this->course);

        $this->course->lessons()->findOrFail($lessonId)->delete();
    }
};
?>

<div class="mx-auto max-w-3xl p-6">
    <a href="{{ route('instructor.courses') }}" class="text-sm underline">← My courses</a>

    <h1 class="mt-4 mb-4 text-2xl font-bold">{{ $course->title }}: lessons</h1>

    <form wire:submit="save" class="mb-8 rounded border p-4">
        <input type="text" wire:model="title" placeholder="Lesson title" class="mb-1 w-full rounded border px-3 py-2">
        @error('title') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror

        <input type="text" wire:model="video_url" placeholder="Video link (optional)" class="mb-1 w-full rounded border px-3 py-2">
        @error('video_url') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror

        <button type="submit" class="mt-2 rounded bg-black px-4 py-2 text-white">Add lesson</button>
    </form>

    @forelse ($this->lessons as $lesson)
        <div wire:key="lesson-{{ $lesson->id }}" class="mb-2 flex items-center justify-between rounded border p-3">
            <span>{{ $lesson->position }}. {{ $lesson->title }}</span>
            <button wire:click="delete({{ $lesson->id }})" wire:confirm="Delete this lesson?" class="text-sm underline">
                Delete
            </button>
        </div>
    @empty
        <p>No lessons yet.</p>
    @endforelse
</div>