<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryManagement extends Component
{
    use WithPagination;

    public $search = '';

    protected $listeners = ['categorySaved' => '$refresh'];

    public function deleteCategory($id)
    {
        $category = Category::find($id);
        if ($category->products()->count() > 0) {
            $this->dispatch('toast', ['type' => 'error', 'message' => 'Cannot delete category with associated products!']);
            return;
        }
        $category->delete();
        $this->dispatch('toast', ['type' => 'success', 'message' => 'Category deleted successfully!']);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $categories = Category::where('name', 'like', '%' . $this->search . '%')
            ->withCount('products')
            ->latest()
            ->paginate(10);

        return view('livewire.admin.category-management', [
            'categories' => $categories
        ])->layout('layouts.admin');
    }
}
