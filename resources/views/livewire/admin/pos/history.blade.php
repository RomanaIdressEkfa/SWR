<div class="p-4 space-y-4">
    <div class="flex flex-col md:flex-row items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-gray-800">Sales History</h1>
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.pos.new') }}" class="px-4 py-2 bg-red-500 text-white rounded-lg font-medium hover:bg-red-600 transition-colors cursor-pointer">
                New Sale
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b border-gray-100">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Search orders, customers, phone, amount..."
                class="w-full md:w-64 pl-4 pr-4 py-2 rounded-lg border border-gray-200 focus:border-red-500 focus:ring-0 text-gray-600 placeholder-gray-400"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-3 text-sm font-medium">Order ID</th>
                        <th class="px-6 py-3 text-sm font-medium">Customer</th>
                        <th class="px-6 py-3 text-sm font-medium">Date</th>
                        <th class="px-6 py-3 text-sm font-medium">Total Amount</th>
                        <th class="px-6 py-3 text-sm font-medium">Items</th>
                        <th class="px-6 py-3 text-sm font-medium">Status</th>
                        <th class="px-6 py-3 text-sm font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        <tr wire:key="{{ $order->id }}" class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">#{{ $order->id }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="text-sm font-medium text-gray-900">{{ $order->customer_name }}</div>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-medium border {{ ($order->customer_type ?? 'walk-in') === 'online' ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-gray-50 text-gray-600 border-gray-100' }}">
                                        {{ ucfirst($order->customer_type ?? 'walk-in') }}
                                    </span>
                                </div>
                                <div class="text-xs text-gray-500">{{ $order->customer_phone }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $order->created_at->format('M d, Y h:i A') }}
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-gray-900">৳{{ number_format($order->total_amount, 0) }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $order->orderItems->sum('quantity') }}</td>
                            <td class="px-6 py-4">
                                <select
                                    wire:change="updateStatus({{ $order->id }}, $event.target.value)"
                                    wire:loading.attr="disabled"
                                    class="text-xs font-medium rounded-full px-2.5 py-2 border-0 cursor-pointer focus:ring-2 focus:ring-offset-2 focus:ring-blue-500
                                    @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($order->status === 'confirmed') bg-blue-100 text-blue-800
                                    @elseif($order->status === 'processing') bg-indigo-100 text-indigo-800
                                    @elseif($order->status === 'shipped') bg-purple-100 text-purple-800
                                    @elseif($order->status === 'delivered') bg-green-100 text-green-800
                                    @elseif($order->status === 'completed') bg-green-100 text-green-800
                                    @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                    @elseif($order->status === 'returned') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800
                                    @endif"
                                >
                                    <option value="pending" @selected($order->status == 'pending')>Pending</option>
                                    <option value="confirmed" @selected($order->status == 'confirmed')>Confirmed</option>
                                    <option value="processing" @selected($order->status == 'processing')>Processing</option>
                                    <option value="shipped" @selected($order->status == 'shipped')>Shipped</option>
                                    <option value="delivered" @selected($order->status == 'delivered')>Delivered</option>
                                    <option value="completed" @selected($order->status == 'completed')>Completed</option>
                                    <option value="cancelled" @selected($order->status == 'cancelled')>Cancelled</option>
                                    <option value="returned" @selected($order->status == 'returned')>Returned</option>
                                </select>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                No sales found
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
