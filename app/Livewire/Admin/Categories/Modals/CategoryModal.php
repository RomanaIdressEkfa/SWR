<?php

namespace App\Livewire\Admin\Categories\Modals;

use App\Models\Category;
use LivewireUI\Modal\ModalComponent;
use Illuminate\Support\Str;

class CategoryModal extends ModalComponent
{
    public $categoryId;
    public $name;
    public $slug;

    public function mount($categoryId = null)
    {
        if ($categoryId) {
            $this->categoryId = $categoryId;
            $category = Category::find($categoryId);
            $this->name = $category->name;
            $this->slug = $category->slug;
        }
    }

    public function updatedName($value)
    {
        if (!$this->categoryId) {
            $this->slug = Str::slug($value);
        }
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . ($this->categoryId ?? 'NULL'),
        ]);

        Category::updateOrCreate(
            ['id' => $this->categoryId],
            [
                'name' => $this->name,
                'slug' => $this->slug,
            ]
        );

        $this->dispatch('categorySaved');
        $this->closeModal();
    }

    public static function modalMaxWidth(): string
    {
        return 'md';
    }

    public function render()
    {
        return view('livewire.admin.categories.modals.category-modal');
    }
}
