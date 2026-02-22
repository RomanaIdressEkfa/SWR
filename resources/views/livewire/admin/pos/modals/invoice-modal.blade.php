<div class="bg-white p-0">
    <style>
        @media print {
            @page {
                margin: 0;
                size: 80mm auto;
            }
            body * {
                visibility: hidden;
            }
            #invoice-content, #invoice-content * {
                visibility: visible;
                color: black !important; /* Force all text to black */
                border-color: black !important; /* Force all borders to black */
            }
            #invoice-content {
                position: fixed; /* Fixed ensures it overlays on top of modals */
                left: 0;
                top: 0;
                width: 76mm !important;
                height: auto !important;
                min-height: 0 !important;
                margin: 0 !important;
                padding: 2mm !important;
                background: white;
                color: black;
                z-index: 999999;
            }

            /* Reset Layout for Print */
            html, body {
                margin: 0 !important;
                padding: 0 !important;
                width: auto !important;
                height: auto !important;
                overflow: visible !important;
            }

            /* Hide Buttons */
            .no-print { display: none !important; }
        }
    </style>
    <div class="bg-white p-8 print:p-0" id="invoice-content">
        <div class="text-center mb-8">
            @php
                $brandName = \App\Models\Setting::where('key', 'brand_name')->value('value') ?? 'SWR';
                $brandLogo = \App\Models\Setting::where('key', 'brand_logo')->value('value');
                $shopAddress = \App\Models\Setting::where('key', 'shop_address')->value('value');
                $shopPhone = \App\Models\Setting::where('key', 'shop_phone')->value('value');
                $invoiceFooterNote = \App\Models\Setting::where('key', 'invoice_footer_note')->value('value') ?? 'Thank you for shopping with us!';
            @endphp
            @if($brandLogo)
                <img src="{{ asset('storage/' . $brandLogo) }}" alt="{{ $brandName }}" class="h-12 mx-auto mb-2 object-contain">
            @else
                <h1 class="text-xl font-bold text-gray-900 mb-2">{{ $brandName }}</h1>
            @endif

            @if($shopAddress)
                <p class="text-sm text-gray-500">{!! nl2br(e($shopAddress)) !!}</p>
            @else
                <p class="text-sm text-gray-500">Store Address, City, Country</p>
            @endif

            @if($shopPhone)
                <p class="text-sm text-gray-500">Phone: {{ $shopPhone }}</p>
            @else
                <p class="text-sm text-gray-500">Phone: +880 1234 567890</p>
            @endif
        </div>
        <div class="flex justify-between mb-8">
            <div>
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Billed To</h3>
                <p class="text-sm font-medium text-gray-900">{{ $order->customer_name }}</p>
                @if($order->customer_address && $order->customer_address !== 'Store Pickup')
                    <p class="text-sm text-gray-500">{{ $order->customer_address }}</p>
                @endif
                @if($order->customer_phone)
                    <p class="text-sm text-gray-500">{{ $order->customer_phone }}</p>
                @endif
                @if($order->customer_email)
                    <p class="text-sm text-gray-500">{{ $order->customer_email }}</p>
                @endif
            </div>
            <div class="text-right">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Invoice Info</h3>
                <p class="text-sm font-medium text-gray-900">#{{ $order->id }}</p>
                <p class="text-sm text-gray-500">{{ $order->created_at->format('M d, Y h:i A') }}</p>
            </div>
        </div>
        <table class="w-full mb-8">
            <thead>
                <tr class="text-left border-b border-gray-200">
                    <th class="pb-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Item</th>
                    <th class="pb-4 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Qty</th>
                    <th class="pb-4 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Price</th>
                    <th class="pb-4 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Total</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @foreach($order->orderItems as $item)
                <tr class="border-b border-gray-100 last:border-0">
                    <td class="py-4 font-medium text-gray-900">{{ $item->product->name ?? 'Product' }}</td>
                    <td class="py-4 text-right text-gray-600">{{ $item->quantity }}</td>
                    <td class="py-4 text-right text-gray-600">৳{{ number_format($item->price, 2) }}</td>
                    <td class="py-4 text-right text-gray-900">৳{{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="flex justify-end border-t border-gray-100 pt-8">
            <div class="w-48 space-y-2">
                @php
                    $subtotal = $order->orderItems->sum('subtotal');
                @endphp
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="font-medium text-gray-900">৳{{ number_format($subtotal, 2) }}</span>
                </div>
                @if($order->shipping_cost > 0)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Shipping Cost</span>
                        <span class="font-medium text-gray-900">৳{{ number_format($order->shipping_cost, 2) }}</span>
                    </div>
                @endif
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Discount</span>
                        <span class="font-medium text-rose-600">-৳{{ number_format($order->discount_amount, 2) }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-base font-bold pt-4 border-t border-gray-100">
                    <span class="text-gray-900">Total</span>
                    <span class="text-rose-600">৳{{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
        <div class="mt-8 text-center text-xs text-gray-400">
            <p>{{ $invoiceFooterNote }}</p>
        </div>
    </div>
    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse print:hidden no-print gap-2 rounded-b-lg">
        <button type="button" onclick="window.print()" class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm cursor-pointer">
            Print Invoice
        </button>
        <button type="button" wire:click="$dispatch('closeModal')" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm cursor-pointer">
            Close
        </button>
    </div>
</div>
