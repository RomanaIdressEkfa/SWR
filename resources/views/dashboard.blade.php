@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-4">Welcome back, {{ auth()->user()->name }}!</h1>
                <p class="text-gray-600 mb-6">This is your personal dashboard where you can manage your orders and profile.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-xl border border-red-100">
                        <h2 class="text-lg font-semibold text-red-800 mb-2">My Orders</h2>
                        <p class="text-sm text-red-600 mb-4">View and track your recent purchases.</p>
                        <a href="{{ url('/orders') }}" class="inline-flex items-center text-red-700 font-medium hover:underline">
                            View Orders
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                    
                    <div class="bg-blue-50 p-6 rounded-xl border border-blue-100">
                        <h2 class="text-lg font-semibold text-blue-800 mb-2">Profile Settings</h2>
                        <p class="text-sm text-blue-600 mb-4">Update your personal information and password.</p>
                        <a href="{{ route('profile.edit') }}" class="inline-flex items-center text-blue-700 font-medium hover:underline">
                            Edit Profile
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
