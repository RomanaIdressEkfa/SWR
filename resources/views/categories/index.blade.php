@extends('layouts.app')

@section('content')
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold text-gray-900 sm:text-4xl">
                {{ $type === 'in-stock' ? 'In Stock Categories' : 'Pre Order Categories' }}
            </h1>
            <p class="mt-4 text-lg text-gray-500">
                Select a category to view {{ $type === 'in-stock' ? 'available' : 'pre-order' }} items.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($categories as $category)
                <x-category-card :category="$category" :type="$type" :index="$loop->index" />
            @endforeach
        </div>
    </div>
@endsection
