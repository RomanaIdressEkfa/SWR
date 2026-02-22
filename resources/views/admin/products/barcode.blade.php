@extends('layouts.admin')

@section('content')
<style>
    @media print {
        @page {
            size: 1.5in 1in;
            margin: 0;
        }
        html, body {
            margin: 0 !important;
            padding: 0 !important;
            overflow: hidden;
            width: 100%;
            height: 100%;
        }
        body {
            visibility: hidden;
            background: white;
        }
        #printable-area {
            visibility: visible;
            position: absolute;
            left: 0;
            top: 0;
            width: 1.5in !important;
            margin: 0 !important;
            padding: 0 !important;
            background: white;
            z-index: 9999;
        }
        #printable-area * {
            visibility: visible;
        }
        .barcode-container {
            display: block !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .barcode-label {
            width: 1.5in !important;
            height: 1in !important;
            page-break-after: always;
            page-break-inside: avoid;
            border: 1px solid black !important;
            display: flex !important;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            margin: 0 !important;
            padding: 1px !important;
            overflow: hidden;
            box-sizing: border-box !important;
            float: none !important;
        }
        .barcode-label:last-child {
            page-break-after: auto !important;
        }
        .no-print {
            display: none !important;
        }
        .barcode-label * {
            color: black !important;
            border-color: black !important;
        }
        .barcode-label img {
            display: block !important;
            max-width: 95% !important;
            height: auto !important;
        }
    }
</style>

<div class="py-6">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6 no-print">
                    <h1 class="text-2xl font-bold text-gray-900">Barcode Generator</h1>
                    <div class="flex gap-4 items-center">
                        <button onclick="window.print()" class="inline-flex items-center px-4 py-2 font-medium text-white bg-red-600 rounded-lg border border-transparent shadow-sm transition-colors cursor-pointer hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            <svg class="mr-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            Print Labels
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-4 py-2 font-medium text-gray-700 bg-white rounded-lg border border-gray-300 shadow-sm transition-colors cursor-pointer hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Back
                        </a>
                    </div>
                </div>

                <div class="pt-8 border-t border-gray-200" id="printable-area">
                    <div class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6 justify-items-center barcode-container">
                        @for($i = 0; $i < $qty; $i++)
                            <div class="barcode-label flex flex-col items-center justify-center p-2 border border-black rounded w-[1.5in] h-[1in] text-center bg-white relative overflow-hidden">
                                <!-- Product Name -->
                                <h2 class="text-[10px] font-bold text-black leading-tight mb-0.5 truncate w-full px-1">{{ $product->name }}</h2>

                                <!-- Price -->
                                @if($product->sale_price && $product->sale_price < $product->price)
                                    <div class="flex gap-1 justify-center items-center mb-0.5">
                                        <p class="text-[8px] text-black line-through decoration-red-500 decoration-1">{{ number_format($product->price, 0) }}</p>
                                        <p class="text-[10px] font-bold text-black">{{ number_format($product->sale_price, 0) }} TK</p>
                                    </div>
                                @else
                                    <p class="text-[10px] font-bold text-black mb-0.5">Price: {{ number_format($product->price, 0) }} TK</p>
                                @endif

                                <!-- Barcode Image -->
                                <div class="flex overflow-hidden justify-center px-1 w-full">
                                    <img src="data:image/png;base64,{{ $barcode }}" alt="Barcode" class="object-fill w-full h-8">
                                </div>

                                <!-- Barcode Number -->
                                <p class="text-[8px] font-mono text-black mt-0.5 tracking-wider">{{ $barcodeValue ?? $product->barcode }}</p>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
