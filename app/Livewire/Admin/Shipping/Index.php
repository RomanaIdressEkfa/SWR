<?php

namespace App\Livewire\Admin\Shipping;

use Livewire\Component;
use App\Models\ShippingLocation;

class Index extends Component
{
    public $locations;

    protected $listeners = ['locationSaved' => '$refresh'];

    public function render()
    {
        $this->locations = ShippingLocation::all();
        return view('livewire.admin.shipping.index')->layout('layouts.admin');
    }

    public function delete($id)
    {
        ShippingLocation::find($id)->delete();
        session()->flash('message', 'Location Deleted Successfully.');
    }
}
