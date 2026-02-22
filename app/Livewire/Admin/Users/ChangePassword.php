<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use LivewireUI\Modal\ModalComponent;

class ChangePassword extends ModalComponent
{
    public $user_id;
    public $password;
    public $password_confirmation;

    public static function modalMaxWidth(): string
    {
        return '2xl';
    }

    public function mount($user)
    {
        $this->user_id = $user;
    }

    public function update()
    {
        $this->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::findOrFail($this->user_id);
        $user->password = bcrypt($this->password);
        $user->save();

        $this->closeModal();
        $this->dispatch('toast', type: 'success', message: 'Password changed successfully!');
    }

    public function render()
    {
        return view('livewire.admin.users.change-password');
    }
}
