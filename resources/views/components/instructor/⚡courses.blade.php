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
};
?>

<div class="mx-auto max-w-3xl p-6">
    <h1 class="mb-4 text-2xl font-bold">My courses</h1>

    <form wire:submit="save" class="mb-8 rounded border p-4">
        <input type="text" wire:model="title" placeholder="Course title" class="mb-1 w-full rounded border px-3 py-2">
        @error('title') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror

        <textarea wire:model="description" placeholder="Description" class="mb-1 w-full rounded border px-3 py-2"></textarea>
        @error('description') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror

        <button type="submit" class="mt-2 rounded bg-black px-4 py-2 text-white">Create course</button>
    </form>

    @forelse ($this->courses as $course)
        <div wire:key="my-course-{{ $course->id }}" class="mb-3 flex items-center justify-between rounded border p-3">
            <div>
                <p class="font-semibold">{{ $course->title }}</p>
                <small>{{ $course->lessons_count }} lessons · {{ $course->published ? 'Published' : 'Draft' }}</small>
            </div>
            <div>
                <a href="{{ route('instructor.lessons', $course) }}" class="mr-3 text-sm underline">Manage lessons</a>

                <button wire:click="togglePublish({{ $course->id }})" class="text-sm underline">
                    {{ $course->published ? 'Unpublish' : 'Publish' }}
                </button>
            </div>
        </div>
    @empty
        <p>You haven't created any courses yet.</p>
    @endforelse
</div>