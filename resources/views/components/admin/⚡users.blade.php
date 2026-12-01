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

<div class="mx-auto max-w-3xl p-6">
    <h1 class="mb-4 text-2xl font-bold">Users</h1>

    @foreach ($this->users as $user)
        <div wire:key="user-{{ $user->id }}" class="mb-2 flex items-center justify-between rounded border p-3">
            <div>
                <p class="font-semibold">{{ $user->name }}</p>
                <small>{{ $user->email }}</small>
            </div>

            <select
                wire:change="changeRole({{ $user->id }}, $event.target.value)"
                @disabled($user->id === auth()->id())
                class="rounded border px-2 py-1"
            >
                @foreach (['student', 'instructor', 'admin'] as $role)
                    <option value="{{ $role }}" @selected($user->role === $role)>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
        </div>
    @endforeach
</div>