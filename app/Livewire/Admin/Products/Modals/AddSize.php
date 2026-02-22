<?php

namespace App\Livewire\Admin\Products\Modals;

use App\Models\Size;
use LivewireUI\Modal\ModalComponent;

class AddSize extends ModalComponent
{
    public $name;

    protected $rules = [
        'name' => 'required|unique:sizes,name',
    ];

    public function save()
    {
        $this->validate();

        Size::create([
            'name' => $this->name,
        ]);

        $this->closeModal();
        $this->dispatch('sizeAdded');
    }

    public function render()
    {
        return view('livewire.admin.products.modals.add-size');
    }

    public static function modalMaxWidth(): string
    {
        return 'sm';
    }
}
