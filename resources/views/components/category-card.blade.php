@props(['category', 'type', 'index' => 0])

@php
    $route = $type === 'in-stock' 
        ? route('in-stock.category', $category->slug) 
        : route('pre-order.category', $category->slug);
        
    $colors = [
        'bg-blue-50 text-blue-700 border-blue-200 hover:bg-blue-100 hover:border-blue-300',
        'bg-purple-50 text-purple-700 border-purple-200 hover:bg-purple-100 hover:border-purple-300',
        'bg-rose-50 text-rose-700 border-rose-200 hover:bg-rose-100 hover:border-rose-300',
        'bg-amber-50 text-amber-700 border-amber-200 hover:bg-amber-100 hover:border-amber-300',
        'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100 hover:border-emerald-300',
        'bg-indigo-50 text-indigo-700 border-indigo-200 hover:bg-indigo-100 hover:border-indigo-300',
    ];
    $colorClass = $colors[$index % count($colors)];
@endphp

<a href="{{ $route }}" class="block group h-full">
    <div class="h-full min-h-[140px] rounded-2xl border-2 transition-all duration-300 flex items-center justify-center p-6 {{ $colorClass }} group-hover:-translate-y-1 group-hover:shadow-lg">
        <h3 class="text-xl font-bold text-center break-words">{{ $category->name }}</h3>
    </div>
</a>
