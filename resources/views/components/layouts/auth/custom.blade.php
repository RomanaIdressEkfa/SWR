<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - {{ $title ?? 'Authentication' }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-50">
            <!-- Header -->
            @livewire('header')

            <!-- Page Content -->
            <main class="py-12">
                <div class="max-w-md mx-auto">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg border border-gray-100">
                        <div class="p-8 text-gray-900">
                            <div class="mb-6 text-center">
                                <h2 class="text-2xl font-bold text-gray-900">{{ $title ?? 'Authentication' }}</h2>
                                @if(isset($description))
                                    <p class="mt-2 text-sm text-gray-600">{{ $description }}</p>
                                @endif
                            </div>
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            @livewire('footer')
        </div>
        @livewireScripts
    </body>
</html>
