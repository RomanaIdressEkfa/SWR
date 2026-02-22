<?php

namespace App\Livewire\Admin\Products\Modals;

use App\Models\Color;
use LivewireUI\Modal\ModalComponent;

class AddColor extends ModalComponent
{
    public $name;

    protected $rules = [
        'name' => 'required|unique:colors,name|min:2',
    ];

    public function save()
    {
        $this->validate();

        Color::create([
            'name' => $this->name,
        ]);

        $this->closeModal();
        $this->dispatch('colorAdded');
    }

    public function render()
    {
        return view('livewire.admin.products.modals.add-color');
    }

    public static function modalMaxWidth(): string
    {
        return 'sm';
    }
}
