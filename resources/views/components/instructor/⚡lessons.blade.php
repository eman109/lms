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

    public ?int $editingId = null;

    public string $editTitle = '';

    public string $editVideoUrl = '';

    public function edit(int $lessonId)
    {
        Gate::authorize('update', $this->course);

        $lesson = $this->course->lessons()->findOrFail($lessonId);

        $this->editingId = $lesson->id;
        $this->editTitle = $lesson->title;
        $this->editVideoUrl = $lesson->video_url ?? '';
        $this->resetValidation();
    }

    public function update()
    {
        Gate::authorize('update', $this->course);

        $this->validate([
            'editTitle' => 'required|string|max:255',
            'editVideoUrl' => 'nullable|url|max:500',
        ], [], ['editTitle' => 'lesson title', 'editVideoUrl' => 'video link']);

        $this->course->lessons()->findOrFail($this->editingId)->update([
            'title' => $this->editTitle,
            'video_url' => $this->editVideoUrl ?: null,
        ]);

        $this->cancelEdit();
    }

    public function cancelEdit()
    {
        $this->reset('editingId', 'editTitle', 'editVideoUrl');
        $this->resetValidation();
    }
};
?>

<div class="mc-page">
    <a href="{{ route('instructor.courses') }}" class="mc-back">← My courses</a>

    <h1 class="mc-title mt-4 mb-6">{{ $course->title }}: lessons</h1>

    <form wire:submit="save" class="mc-card mb-8 p-4">
        <input type="text" wire:model="title" placeholder="Lesson title" class="mc-input mb-1 w-full">
        @error('title') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror

        <input type="text" wire:model="video_url" placeholder="Video link (optional)" class="mc-input mt-2 mb-1 w-full">
        @error('video_url') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror

        <button type="submit" class="mc-btn mt-2">Add lesson</button>
    </form>

    @forelse ($this->lessons as $lesson)
        @if ($editingId === $lesson->id)
            <form wire:key="edit-lesson-{{ $lesson->id }}" wire:submit="update" class="mc-card mb-2 border-forest p-4">
                <input type="text" wire:model="editTitle" placeholder="Lesson title" aria-label="Lesson title" class="mc-input mb-1 w-full">
                @error('editTitle') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror

                <input type="text" wire:model="editVideoUrl" placeholder="Video link (optional)" aria-label="Video link" class="mc-input mt-2 mb-1 w-full">
                @error('editVideoUrl') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror

                <div class="mt-2 flex items-center gap-4">
                    <button type="submit" class="mc-btn">Save</button>
                    <button type="button" wire:click="cancelEdit" class="mc-link-quiet text-sm">Cancel</button>
                </div>
            </form>
            @continue
        @endif

        <div wire:key="lesson-{{ $lesson->id }}" class="mc-card mb-2 flex flex-wrap items-center justify-between gap-x-4 gap-y-2 px-4 py-3">
            <span class="min-w-48 flex-1"><span class="mr-1 text-muted tabular-nums">{{ $lesson->position }}.</span> {{ $lesson->title }}</span>
            <div class="flex items-center gap-4 text-sm">
                <button wire:click="edit({{ $lesson->id }})" class="mc-link">Edit</button>
                <button wire:click="delete({{ $lesson->id }})" wire:confirm="Delete this lesson?" class="mc-link-quiet">
                    Delete
                </button>
            </div>
        </div>
    @empty
        <p class="mc-meta">No lessons yet.</p>
    @endforelse
</div>