<div class="py-6">
    <div class="max-w-full mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                    <h1 class="text-2xl font-bold">Role Management</h1>
                    <button wire:click="$dispatch('openModal', { component: 'admin.roles.modals.role-modal' })" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors cursor-pointer">
                        Create New Role
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Permissions</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($roles as $role)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $role->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $role->description }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($role->permissions as $permission)
                                                <span class="px-2 py-0.5 bg-blue-100 text-blue-800 text-xs rounded-full">
                                                    {{ $permission->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button wire:click="$dispatch('openModal', { component: 'admin.roles.modals.role-modal', arguments: { roleId: {{ $role->id }} } })" class="text-indigo-600 hover:text-indigo-900 mr-3" title="Edit Role">
                                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        <button
                                            x-on:click="
                                                Toastify({
                                                    text: 'Are you sure you want to delete this role?',
                                                    duration: -1,
                                                    close: true,
                                                    gravity: 'top',
                                                    position: 'right',
                                                    stopOnFocus: true,
                                                    style: {
                                                        background: '#1f2937',
                                                        color: '#fff',
                                                        padding: '15px',
                                                        borderRadius: '8px',
                                                        boxShadow: '0 4px 6px -1px rgba(0, 0, 0, 0.1)'
                                                    },
                                                    node: (() => {
                                                        const div = document.createElement('div');
                                                        div.className = 'mt-3 flex gap-2 justify-end';

                                                        const cancelBtn = document.createElement('button');
                                                        cancelBtn.innerText = 'Cancel';
                                                        cancelBtn.className = 'px-3 py-1 text-xs bg-gray-600 hover:bg-gray-700 rounded text-white transition';
                                                        cancelBtn.onclick = function() {
                                                            this.closest('.toastify').querySelector('.toast-close').click();
                                                        };

                                                        const confirmBtn = document.createElement('button');
                                                        confirmBtn.innerText = 'Delete';
                                                        confirmBtn.className = 'px-3 py-1 text-xs bg-red-600 hover:bg-red-700 rounded text-white transition';
                                                        confirmBtn.onclick = () => {
                                                            $wire.deleteRole({{ $role->id }});
                                                            document.querySelectorAll('.toastify.active').forEach(t => t.querySelector('.toast-close').click());
                                                        };

                                                        div.appendChild(cancelBtn);
                                                        div.appendChild(confirmBtn);
                                                        return div;
                                                    })()
                                                }).showToast();
                                            "
                                            class="text-red-600 hover:text-red-900"
                                            title="Delete Role"
                                        >
                                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-center text-gray-500">No roles found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
