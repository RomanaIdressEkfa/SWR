<div class="bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all w-full md:w-[800px]">
    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 md:p-8">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg md:text-xl font-semibold text-gray-900">{{ $roleId ? 'Edit Role' : 'Create Role' }}</h3>
            <button wire:click="$dispatch('closeModal')" class="text-gray-400 hover:text-gray-500 cursor-pointer">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role Name</label>
                <input type="text" wire:model="name" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm p-2.5" wire:keydown.enter="save" placeholder="e.g. Manager">
                @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea wire:model="description" rows="3" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm p-2.5" placeholder="Brief description of the role..."></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Permissions</label>
                <div class="bg-gray-50 rounded-lg border border-gray-200 p-4 max-h-80 overflow-y-auto">
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($permissions as $permission)
                            <label class="inline-flex items-center space-x-2 cursor-pointer p-2 bg-white border border-gray-200 rounded shadow-sm hover:border-blue-400 hover:shadow-md transition-all">
                                <input type="checkbox" wire:model="selectedPermissions" value="{{ $permission->id }}" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-5 w-5">
                                <span class="text-sm font-medium text-gray-700 select-none">{{ $permission->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                @error('selectedPermissions') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                <p class="text-xs text-gray-500 mt-2">Select the permissions this role should have.</p>
            </div>
        </div>
    </div>
    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-2">
        <button type="button" wire:click="save" wire:loading.attr="disabled" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:w-auto sm:text-sm disabled:opacity-50 cursor-pointer transition-colors">
            <span wire:loading.remove wire:target="save">Save Changes</span>
            <span wire:loading wire:target="save">Saving...</span>
        </button>
        <button type="button" wire:click="$dispatch('closeModal')" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:w-auto sm:text-sm cursor-pointer transition-colors">Cancel</button>
    </div>
</div>
