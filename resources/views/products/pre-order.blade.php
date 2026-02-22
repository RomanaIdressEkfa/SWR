@extends('layouts.app')

@section('content')
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Pre Order Products</h1>
            <p class="text-gray-600">Reserve your favorite items today!</p>
        </div>

        @livewire('stock-products', ['stockType' => 'out-of-stock'])
    </div>
@endsection
