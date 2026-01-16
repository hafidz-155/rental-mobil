@extends('layouts.app')

@section('content')
<div class="min-h-screen flex bg-white">
    <!-- Image Section (Hidden on mobile) -->
    <div class="hidden lg:block lg:w-1/2 relative overflow-hidden bg-slate-900">
        <img class="absolute inset-0 h-full w-full object-cover opacity-80" src="https://images.unsplash.com/photo-1542362567-b07e54358753?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="Car Dashboard">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/50 to-purple-900/50 mix-blend-multiply"></div>
        <div class="relative h-full flex flex-col justify-center px-12 text-white">
            <h2 class="text-4xl font-bold mb-4">Join the Journey</h2>
            <p class="text-xl text-blue-100 max-w-md">Create an account to start booking premium vehicles instantly. Easy, fast, and secure.</p>
        </div>
    </div>

    <!-- Form Section -->
    <div class="flex-1 flex flex-col justify-center py-12 px-4 sm:px-6 lg:flex-none lg:w-1/2 lg:px-20 xl:px-24">
        <div class="mx-auto w-full max-w-sm lg:w-96">
            <div class="mb-10 text-center lg:text-left">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-blue-600 font-bold text-2xl mb-8">
                    <i class="fas fa-car-side"></i> RentalMobil
                </a>
                <h2 class="text-3xl font-extrabold text-gray-900">
                    Create an account
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Get started with your free account today.
                </p>
            </div>

            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                    <div class="mt-1">
                        <input id="name" name="name" type="text" required 
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition @error('name') border-red-500 @enderror" 
                            value="{{ old('name') }}" placeholder="John Doe">
                        @error('name')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required 
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition @error('email') border-red-500 @enderror" 
                            value="{{ old('email') }}" placeholder="you@example.com">
                        @error('email')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <div class="mt-1">
                            <input id="password" name="password" type="password" autocomplete="new-password" required 
                                class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition @error('password') border-red-500 @enderror" 
                                placeholder="••••••••">
                            @error('password')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="password-confirm" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                        <div class="mt-1">
                            <input id="password-confirm" name="password_confirmation" type="password" autocomplete="new-password" required 
                                class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition" 
                                placeholder="••••••••">
                        </div>
                    </div>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition shadow-blue-500/30 hover:shadow-blue-500/50">
                        Register Account
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-600">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-500">
                        Sign in instead
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
