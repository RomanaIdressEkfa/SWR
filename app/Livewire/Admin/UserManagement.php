<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Role;
use Livewire\Component;
use Livewire\WithPagination;

class UserManagement extends Component
{
    use WithPagination;

    public $search = '';

    public function mount()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Only administrators can manage users.');
        }
    }

    // Modals

    public function deleteUser($userId)
    {
        $user = User::find($userId);
        if ($user) {
            $user->delete();
            $this->dispatch('toast', ['type' => 'success', 'message' => 'User deleted successfully!']);
        }
    }

    public function toggleRole($userId)
    {
        $user = User::find($userId);
        if ($user && $user->isEmployee()) {
            $user->role = $user->role === User::ROLE_ADMIN ? User::ROLE_EMPLOYEE : User::ROLE_ADMIN;
            $user->save();

            // Sync with the new role system
            $roleModel = Role::where('slug', $user->role)->first();
            if ($roleModel) {
                $user->roles()->sync([$roleModel->id]);
            }

            $this->dispatch('toast', ['type' => 'success', 'message' => 'Role updated successfully!']);
        }
    }

    public function render()
    {
        $query = User::query()
            ->where('user_type', User::TYPE_EMPLOYEE)
            ->where('id', '!=', auth()->id()) // Don't show current user
            ->when($this->search, function ($q) {
                $q->where(function ($subQ) {
                    $subQ->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%')
                        ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            });

        $users = $query->latest()->paginate(10);

        return view('livewire.admin.user-management', [
            'users' => $users,
            'activeTab' => 'employees',
        ])->layout('layouts.admin');
    }
}
