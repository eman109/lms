<?php

use App\Models\Course;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    #[Validate('required|string|max:255')]
    public string $title = '';

    #[Validate('nullable|string|max:2000')]
    public string $description = '';

    public function mount()
    {
        Gate::authorize('create', Course::class);
    }

    #[Computed]
    public function courses()
    {
        return auth()->user()->taughtCourse()->withCount('lessons')->latest()->get();
    }

    public function save()
    {
        Gate::authorize('create', Course::class);
        $this->validate();

        auth()->user()->taughtCourse()->create([
            'title' => $this->title,
            'description' => $this->description,
        ]);

        $this->reset('title', 'description');
    }

    public function togglePublish(int $courseId)
    {
        $course = Course::findOrFail($courseId);
        Gate::authorize('update', $course);

        $course->update(['published' => ! $course->published]);
    }

    public ?int $editingId = null;

    public string $editTitle = '';

    public string $editDescription = '';

    public function edit(int $courseId)
    {
        $course = Course::findOrFail($courseId);
        Gate::authorize('update', $course);

        $this->editingId = $course->id;
        $this->editTitle = $course->title;
        $this->editDescription = $course->description ?? '';
        $this->resetValidation();
    }

    public function update()
    {
        $course = Course::findOrFail($this->editingId);
        Gate::authorize('update', $course);

        $this->validate([
            'editTitle' => 'required|string|max:255',
            'editDescription' => 'nullable|string|max:2000',
        ], [], ['editTitle' => 'title', 'editDescription' => 'description']);

        $course->update([
            'title' => $this->editTitle,
            'description' => $this->editDescription,
        ]);

        $this->cancelEdit();
    }

    public function cancelEdit()
    {
        $this->reset('editingId', 'editTitle', 'editDescription');
        $this->resetValidation();
    }

    public function delete(int $courseId)
    {
        $course = Course::findOrFail($courseId);
        Gate::authorize('update', $course);

        $course->delete();
    }
};
?>

<div class="mc-page">
    <h1 class="mc-title mb-6">My courses</h1>

    <form wire:submit="save" class="mc-card mb-8 p-4">
        <input type="text" wire:model="title" placeholder="Course title" class="mc-input mb-1 w-full">
        @error('title') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror

        <textarea wire:model="description" placeholder="Description" class="mc-input mt-2 mb-1 w-full"></textarea>
        @error('description') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror

        <button type="submit" class="mc-btn mt-2">Create course</button>
    </form>

    @forelse ($this->courses as $course)
        @if ($editingId === $course->id)
            <form wire:key="edit-course-{{ $course->id }}" wire:submit="update" class="mc-card mb-2 border-forest p-4">
                <input type="text" wire:model="editTitle" placeholder="Course title" aria-label="Course title" class="mc-input mb-1 w-full">
                @error('editTitle') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror

                <textarea wire:model="editDescription" placeholder="Description" aria-label="Description" class="mc-input mt-2 mb-1 w-full"></textarea>
                @error('editDescription') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror

                <div class="mt-2 flex items-center gap-4">
                    <button type="submit" class="mc-btn">Save</button>
                    <button type="button" wire:click="cancelEdit" class="mc-link-quiet text-sm">Cancel</button>
                </div>
            </form>
            @continue
        @endif

        <div wire:key="my-course-{{ $course->id }}" class="mc-card mb-2 flex items-center justify-between gap-4 px-4 py-3">
            <div>
                <p class="font-semibold">{{ $course->title }}</p>
                <small class="text-muted">{{ $course->lessons_count }} lessons · <span @class(['mc-tag', 'bg-forest-soft text-forest' => $course->published, 'bg-sunken text-muted' => ! $course->published])>{{ $course->published ? 'Published' : 'Draft' }}</span></small>
            </div>
            <div>
                <a href="{{ route('instructor.lessons', $course) }}" class="mc-link mr-4 text-sm">Manage lessons</a>

                <button wire:click="edit({{ $course->id }})" class="mc-link mr-4 text-sm">Edit</button>

                <button wire:click="togglePublish({{ $course->id }})" class="mc-link mr-4 text-sm">
                    {{ $course->published ? 'Unpublish' : 'Publish' }}
                </button>

                <button wire:click="delete({{ $course->id }})" wire:confirm="Delete this course? Its lessons and students' progress will be deleted too." class="mc-link-quiet text-sm">
                    Delete
                </button>
            </div>
        </div>
    @empty
        <p class="mc-meta">You haven't created any courses yet.</p>
    @endforelse
</div>