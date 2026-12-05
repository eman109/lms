<?php

use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    public function mount()
    {
        abort_unless(auth()->user()->role === 'admin', 403);
    }

    #[Computed]
    public function users()
    {
        return User::orderBy('name')->get();
    }

    public function changeRole(int $userId, string $role)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        abort_unless(in_array($role, ['student', 'instructor', 'admin']), 422);
        abort_if($userId === auth()->id(), 403);

        $user = User::findOrFail($userId);
        $user->role = $role;
        $user->save();
    }
};
?>

<div class="mc-page">
    <h1 class="mc-title mb-6">Users</h1>

    @foreach ($this->users as $user)
        <div wire:key="user-{{ $user->id }}" class="mc-card mb-2 flex items-center justify-between gap-4 px-4 py-3">
            <div>
                <p class="font-semibold">{{ $user->name }}</p>
                <small class="text-muted">{{ $user->email }}</small>
            </div>

            <select
                wire:change="changeRole({{ $user->id }}, $event.target.value)"
                @disabled($user->id === auth()->id())
                class="mc-input py-1 text-sm enabled:cursor-pointer disabled:opacity-60"
            >
                @foreach (['student', 'instructor', 'admin'] as $role)
                    <option value="{{ $role }}" @selected($user->role === $role)>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
        </div>
    @endforeach
</div>