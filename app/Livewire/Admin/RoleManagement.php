<?php

namespace App\Livewire\Admin;

use App\Models\Role;
use App\Models\Permission;
use Livewire\Component;
use Livewire\Attributes\On;

class RoleManagement extends Component
{
    public function mount()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }
    }

    #[On('refresh-roles')] 
    public function refresh() 
    {
        // Just to refresh the component
    }

    public function deleteRole($id)
    {
        Role::find($id)->delete();
        $this->dispatch('toast', ['type' => 'success', 'message' => 'Role deleted successfully!']);
    }

    public function render()
    {
        return view('livewire.admin.role-management', [
            'roles' => Role::with('permissions')->get(),
            'permissions' => Permission::all(),
        ])->layout('layouts.admin');
    }
}
