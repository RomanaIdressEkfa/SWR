@extends('layouts.app')

@section('content')
    <div class="flex flex-col items-center justify-center min-h-[60vh] py-12 bg-gray-50 sm:px-6 lg:px-8">
        <div class="w-full max-w-md px-6 py-8 bg-white shadow-md rounded-lg">
            <div class="mb-6 text-center">
                <h2 class="text-2xl font-bold text-gray-900">{{ __('Forgot password?') }}</h2>
                <p class="mt-2 text-sm text-gray-600">
                    {{ __('No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-6">
                @csrf

                <!-- Email Address -->
                <div class="space-y-2">
                    <flux:input
                        name="email"
                        :label="__('Email Address')"
                        type="email"
                        required
                        autofocus
                        placeholder="email@example.com"
                        class="w-full"
                    />
                    <flux:error name="email" />
                </div>

                <flux:button variant="primary" type="submit" class="w-full justify-center" data-test="email-password-reset-link-button">
                    {{ __('Email password reset link') }}
                </flux:button>
            </form>

            <div class="mt-6 text-center text-sm text-gray-600">
                <span>{{ __('Remember your password?') }}</span>
                <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500" wire:navigate>
                    {{ __('Log in') }}
                </a>
            </div>
        </div>
    </div>
@endsection
