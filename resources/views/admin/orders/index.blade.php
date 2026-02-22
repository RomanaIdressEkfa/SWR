@extends('layouts.admin')

@section('content')
<div class="py-6">
    <div class="max-w-full mx-auto ">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                    <h1 class="text-2xl font-semibold text-gray-900">Orders Management</h1>
                    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex gap-2 w-full sm:w-auto">
                        <div class="relative w-full sm:w-64">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search by ID, name, phone..."
                                class="pl-12 pr-4 py-2.5 rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 w-full transition-all duration-200"
                            >
                        </div>
                    </form>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-2 py-2 sm:px-4 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                                <th class="px-2 py-2 sm:px-4 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="px-2 py-2 sm:px-4 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
                                <th class="px-2 py-2 sm:px-4 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-2 py-2 sm:px-4 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-2 py-2 sm:px-4 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-2 py-2 sm:px-4 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($orders as $order)
                                <tr onclick="window.location='{{ route('admin.orders.show', $order) }}'" class="cursor-pointer hover:bg-gray-50 transition duration-150 ease-in-out">
                                    <td class="px-2 py-2 sm:px-4 sm:py-3 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">#{{ $order->id }}</div>
                                    </td>
                                    <td class="px-2 py-2 sm:px-4 sm:py-3 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $order->customer_name ?: ($order->user ? $order->user->name : 'Guest Customer') }}</div>
                                        <div class="text-sm text-gray-500">{{ $order->customer_email ?: ($order->user ? $order->user->email : '') }}</div>
                                        <div class="text-sm text-gray-500">{{ $order->customer_phone ?: ($order->user ? $order->user->phone : '') }}</div>
                                    </td>
                                    <td class="px-2 py-2 sm:px-4 sm:py-3 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $order->orderItems->count() }} items</div>
                                        <div class="text-sm text-gray-500">
                                            @foreach($order->orderItems->take(2) as $item)
                                                {{ $item->product->name }}{{ $loop->last ? '' : ', ' }}
                                            @endforeach
                                            @if($order->orderItems->count() > 2)
                                                ...
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-2 py-2 sm:px-4 sm:py-3 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">৳{{ number_format($order->total_amount, 0) }}</div>
                                    </td>
                                    <td class="px-2 py-2 sm:px-4 sm:py-3 whitespace-nowrap">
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
                                    </td>
                                    <td class="px-2 py-2 sm:px-4 sm:py-3 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $order->created_at->format('M d, Y') }}</div>
                                        <div class="text-sm text-gray-500">{{ $order->created_at->format('h:i A') }}</div>
                                    </td>
                                    <td class="px-2 py-2 sm:px-4 sm:py-3 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
