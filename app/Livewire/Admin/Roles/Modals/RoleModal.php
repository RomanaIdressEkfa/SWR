<?php

namespace App\Livewire\Admin\Roles\Modals;

use App\Models\Role;
use App\Models\Permission;
use LivewireUI\Modal\ModalComponent;
use Illuminate\Support\Str;

class RoleModal extends ModalComponent
{
    public $roleId = null;
    public $name;
    public $description;
    public $selectedPermissions = [];

    public function mount($roleId = null)
    {
        if ($roleId) {
            $this->roleId = $roleId;
            $role = Role::find($roleId);
            if ($role) {
                $this->name = $role->name;
                $this->description = $role->description;
                $this->selectedPermissions = $role->permissions->pluck('id')->toArray();
            }
        }
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|unique:roles,name,' . ($this->roleId ?? 'NULL'),
            'selectedPermissions' => 'required|array|min:1',
        ]);

        $role = Role::updateOrCreate(
            ['id' => $this->roleId],
            [
                'name' => $this->name,
                'slug' => Str::slug($this->name),
                'description' => $this->description
            ]
        );

        $role->permissions()->sync($this->selectedPermissions);

        $this->closeModal();
        $this->dispatch('refresh-roles');
        $this->dispatch('toast', ['type' => 'success', 'message' => 'Role saved successfully!']);
    }

    public function render()
    {
        return view('livewire.admin.roles.modals.role-modal', [
            'permissions' => Permission::all(),
        ]);
    }

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }
}
