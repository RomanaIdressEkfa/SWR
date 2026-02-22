@extends('layouts.admin')

@section('content')
<div class="py-2 sm:py-6 lg:py-12">
    <div class="max-w-7xl mx-auto px-0 ">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-2 sm:p-6 text-gray-900">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 sm:mb-6 gap-3 sm:gap-0">
                    <h1 class="text-xl sm:text-2xl font-semibold text-gray-900">Order Details #{{ $order->id }}</h1>
                    <div class="flex gap-2 w-full sm:w-auto">
                        <button onclick="Livewire.dispatch('openModal', { component: 'admin.pos.modals.invoice-modal', arguments: { orderId: {{ $order->id }} } })"
                            class="w-full sm:w-auto text-center bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 text-sm sm:text-base cursor-pointer flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            Print Invoice
                        </button>
                        <a href="{{ $order->source === 'pos' ? route('admin.pos.history') : route('admin.orders.index') }}" class="w-full sm:w-auto text-center bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 text-sm sm:text-base">
                            Back to {{ $order->source === 'pos' ? 'History' : 'Orders' }}
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Order Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 mb-4 sm:mb-8">
                    <div class="bg-gray-50 rounded-lg p-3 sm:p-6">
                        <h3 class="text-base sm:text-lg font-medium text-gray-900 mb-2 sm:mb-4">Customer Information</h3>
                        <div class="space-y-2 text-sm sm:text-base">
                            <p><span class="font-medium">Customer Type:</span>
                                <span class="px-2 py-0.5 rounded text-xs font-medium border {{ ($order->customer_type ?? 'walk-in') === 'online' ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-gray-50 text-gray-600 border-gray-100' }}">
                                    {{ ucfirst($order->customer_type ?? 'walk-in') }}
                                </span>
                            </p>
                            <p><span class="font-medium">Name:</span> {{ $order->customer_name }}</p>
                            <p><span class="font-medium">Email:</span> {{ $order->customer_email }}</p>
                            <p><span class="font-medium">Phone:</span> {{ $order->customer_phone }}</p>
                            @if($order->customer_address)
                                <p><span class="font-medium">Address:</span> {{ $order->customer_address }}</p>
                            @endif
                            <p><span class="font-medium">Order Date:</span> {{ $order->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-3 sm:p-6">
                        <h3 class="text-base sm:text-lg font-medium text-gray-900 mb-2 sm:mb-4">Order Summary</h3>
                        <div class="space-y-2 text-sm sm:text-base">
                            <p><span class="font-medium">Order ID:</span> #{{ $order->id }}</p>
                            <p><span class="font-medium">Status:</span>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                    @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($order->status == 'confirmed') bg-blue-100 text-blue-800
                                    @elseif($order->status == 'processing') bg-indigo-100 text-indigo-800
                                    @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                                    @elseif($order->status == 'delivered') bg-green-100 text-green-800
                                    @elseif($order->status == 'completed') bg-green-100 text-green-800
                                    @elseif($order->status == 'cancelled') bg-red-100 text-red-800
                                    @elseif($order->status == 'returned') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </p>
                            <p><span class="font-medium">Shipping Cost:</span> ৳{{ number_format($order->shipping_cost, 0) }}</p>
                            <p><span class="font-medium">Total Amount:</span> ৳{{ number_format($order->total_amount, 0) }}</p>
                        </div>

                        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="mt-4">
                            @csrf
                            @method('PATCH')
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center space-y-2 sm:space-y-0 sm:space-x-2">
                                <label for="status" class="text-sm font-medium text-gray-700">Update Status:</label>
                                <select name="status" id="status" class="w-full sm:w-auto border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 text-sm sm:text-base">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    <option value="returned" {{ $order->status == 'returned' ? 'selected' : '' }}>Returned</option>
                                </select>
                                <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm sm:text-base cursor-pointer">
                                    Update
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="mb-4 sm:mb-8">
                    <h3 class="text-base sm:text-lg font-medium text-gray-900 mb-2 sm:mb-4">Order Items</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-2 py-2 sm:px-6 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                    <th class="px-2 py-2 sm:px-6 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                    <th class="px-2 py-2 sm:px-6 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                    <th class="px-2 py-2 sm:px-6 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td class="px-2 py-2 sm:px-6 sm:py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="h-10 w-10 object-cover rounded">
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                                                    <div class="text-sm text-gray-500">{{ $item->product->category->name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-2 py-2 sm:px-6 sm:py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">৳{{ number_format($item->price, 0) }}</div>
                                        </td>
                                        <td class="px-2 py-2 sm:px-6 sm:py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $item->quantity }}</div>
                                        </td>
                                        <td class="px-2 py-2 sm:px-6 sm:py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">৳{{ number_format($item->subtotal, 0) }}</div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Order Total -->
                <div class="bg-gray-50 rounded-lg p-3 sm:p-6">
                    <div class="space-y-2 text-sm sm:text-base">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="text-gray-900 font-medium">৳{{ number_format($order->orderItems->sum('subtotal'), 0) }}</span>
                        </div>
                        @if($order->discount_amount > 0)
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Discount</span>
                                <span class="text-rose-600 font-medium">-৳{{ number_format($order->discount_amount, 0) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Shipping Cost</span>
                            <span class="text-gray-900 font-medium">৳{{ number_format($order->shipping_cost, 0) }}</span>
                        </div>
                        <div class="border-t border-gray-200 pt-4 flex justify-between items-center">
                            <h3 class="text-base sm:text-lg font-medium text-gray-900">Order Total</h3>
                            <p class="text-xl sm:text-2xl font-bold text-gray-900">৳{{ number_format($order->total_amount, 0) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
