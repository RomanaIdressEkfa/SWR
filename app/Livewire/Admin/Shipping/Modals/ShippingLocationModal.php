<?php

namespace App\Livewire\Admin\Shipping\Modals;

use App\Models\ShippingLocation;
use LivewireUI\Modal\ModalComponent;

class ShippingLocationModal extends ModalComponent
{
    public $locationId;
    public $name;
    public $shipping_cost;
    public $delivery_days;
    public $is_active = true;

    public function mount($locationId = null)
    {
        if ($locationId) {
            $this->locationId = $locationId;
            $location = ShippingLocation::findOrFail($locationId);
            $this->name = $location->name;
            $this->shipping_cost = $location->shipping_cost;
            $this->delivery_days = $location->delivery_days;
            $this->is_active = $location->is_active;
        }
    }

    public function save()
    {
        $this->validate([
            'name' => 'required',
            'shipping_cost' => 'required|numeric',
            'delivery_days' => 'required|integer',
        ]);

        ShippingLocation::updateOrCreate(['id' => $this->locationId], [
            'name' => $this->name,
            'shipping_cost' => $this->shipping_cost,
            'delivery_days' => $this->delivery_days,
            'is_active' => $this->is_active,
        ]);

        $this->dispatch('locationSaved');
        $this->closeModal();
    }

    public static function modalMaxWidth(): string
    {
        return '2xl';
    }

    public function render()
    {
        return view('livewire.admin.shipping.modals.shipping-location-modal');
    }
}
