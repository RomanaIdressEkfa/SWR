<div class="p-4 space-y-4">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Pre-Orders Management</h1>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex flex-col md:flex-row gap-4">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Search pre-orders..."
                class="flex-1 pl-4 pr-4 py-2 rounded-lg border border-gray-200 focus:border-rose-500 focus:ring-0 text-gray-600 placeholder-gray-400"
            >
            <select wire:model.live="statusFilter" class="w-full md:w-48 pl-4 pr-8 py-2 rounded-lg border border-gray-200 focus:border-rose-500 focus:ring-0 text-gray-600 bg-gray-50">
                <option value="">All Statuses</option>
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="processing">Processing</option>
                <option value="shipped">Shipped</option>
                <option value="delivered">Delivered</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
                <option value="returned">Returned</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-3 text-sm font-medium">Order ID</th>
                        <th class="px-6 py-3 text-sm font-medium">Customer</th>
                        <th class="px-6 py-3 text-sm font-medium">Items</th>
                        <th class="px-6 py-3 text-sm font-medium">Date</th>
                        <th class="px-6 py-3 text-sm font-medium">Total Amount</th>
                        <th class="px-6 py-3 text-sm font-medium">Status</th>
                        <th class="px-6 py-3 text-sm font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        <tr wire:key="{{ $order->id }}" class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">#{{ $order->id }}</td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $order->customer_name ?: ($order->user ? $order->user->name : 'Guest Customer') }}</div>
                                <div class="text-xs text-gray-500">{{ $order->customer_phone ?: ($order->user ? $order->user->phone : '') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ $order->orderItems->count() }} items</div>
                                <div class="text-xs text-gray-500 truncate max-w-xs">
                                    @foreach($order->orderItems->take(2) as $item)
                                        {{ $item->product->name }}{{ $loop->last ? '' : ', ' }}
                                    @endforeach
                                    @if($order->orderItems->count() > 2) ... @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $order->created_at->format('M d, Y h:i A') }}
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-gray-900">৳{{ number_format($order->total_amount, 0) }}</td>
                            <td class="px-6 py-4">
                                <select
                                    wire:change="updateStatus({{ $order->id }}, $event.target.value)"
                                    class="text-xs font-medium rounded-full px-2.5 py-0.5 border-0 cursor-pointer focus:ring-2 focus:ring-offset-2 focus:ring-blue-500
                                    @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($order->status == 'confirmed') bg-blue-100 text-blue-800
                                    @elseif($order->status == 'processing') bg-indigo-100 text-indigo-800
                                    @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                                    @elseif($order->status == 'delivered') bg-green-100 text-green-800
                                    @elseif($order->status == 'completed') bg-green-100 text-green-800
                                    @elseif($order->status == 'cancelled') bg-red-100 text-red-800
                                    @elseif($order->status == 'returned') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800
                                    @endif"
                                >
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    <option value="returned" {{ $order->status == 'returned' ? 'selected' : '' }}>Returned</option>
                                </select>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                No pre-orders found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $orders->links() }}
        </div>
    </div>
</div>
