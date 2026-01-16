<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rental Mobil - Sewa Mobil Mudah & Cepat</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- UI -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="antialiased bg-gray-50 text-slate-800 flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                        <div class="bg-blue-600 text-white p-2 rounded-lg group-hover:bg-blue-700 transition">
                            <i class="fas fa-car-side text-xl"></i>
                        </div>
                        <span class="font-bold text-xl tracking-tight text-slate-900">Rental<span class="text-blue-600">Mobil</span></span>
                    </a>
                    
                    <!-- Desktop Menu -->
                    <div class="hidden sm:ml-10 sm:flex sm:space-x-8">
                        <a href="{{ route('home') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-500 hover:text-blue-600 border-b-2 border-transparent hover:border-blue-600 transition-all {{ request()->routeIs('home') ? 'text-blue-600 border-blue-600' : '' }}">
                            Home
                        </a>
                        <a href="{{ route('cars.index') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-500 hover:text-blue-600 border-b-2 border-transparent hover:border-blue-600 transition-all {{ request()->routeIs('cars*') ? 'text-blue-600 border-blue-600' : '' }}">
                            Browse Cars
                        </a>
                    </div>
                </div>

                <!-- Auth Buttons -->
                <div class="flex items-center gap-4">
                    @guest
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600 transition">Log in</a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition shadow-lg shadow-slate-900/20">Sign Up</a>
                    @else
                        <!-- Dropdown -->
                        <div class="relative group">
                            <button class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-blue-600 transition">
                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <span class="hidden sm:inline">{{ Auth::user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs ml-1"></i>
                            </button>
                            
                            <!-- Fix: Added wrapper with pt-2 to bridge the hover gap -->
                            <div class="absolute right-0 top-full pt-2 w-56 hidden group-hover:block z-50">
                                <div class="bg-white rounded-xl shadow-xl py-2 border border-gray-100 animate-fade-in-up">
                                    <div class="px-4 py-3 border-b border-gray-100">
                                        <p class="text-xs text-gray-500 uppercase font-semibold tracking-wider">Signed in as</p>
                                        <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->email }}</p>
                                    </div>
                                    
                                    @if(in_array(Auth::user()->role, ['admin', 'superadmin']))
                                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                                            <i class="fas fa-tachometer-alt w-5"></i> Admin Dashboard
                                        </a>
                                    @endif
                                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                                        <i class="fas fa-history w-5"></i> My Bookings
                                    </a>
                                    
                                    <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-100 mt-2">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                            <i class="fas fa-sign-out-alt w-5"></i> Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow">
        @if(!request()->routeIs('home'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @endif
        
        <!-- Toast Notifications (Fixed Bottom Right) -->
        <div id="toast-container" class="fixed bottom-5 right-5 z-50 space-y-3">
            @if(session('success'))
                <div class="toast-message transform transition-all duration-300 ease-out translate-y-0 opacity-100 bg-white border-l-4 border-green-500 rounded-xl shadow-2xl p-4 flex items-center gap-3 min-w-[320px] max-w-md" role="alert">
                    <div class="flex-shrink-0 bg-green-100 rounded-full p-2 text-green-600">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-gray-900 text-sm">Success</p>
                        <p class="text-gray-600 text-sm">{{ session('success') }}</p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-gray-400 hover:text-gray-600 transition">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="toast-message transform transition-all duration-300 ease-out translate-y-0 opacity-100 bg-white border-l-4 border-red-500 rounded-xl shadow-2xl p-4 flex items-center gap-3 min-w-[320px] max-w-md" role="alert">
                    <div class="flex-shrink-0 bg-red-100 rounded-full p-2 text-red-600">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-gray-900 text-sm">Error</p>
                        <p class="text-gray-600 text-sm">{{ session('error') }}</p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-gray-400 hover:text-gray-600 transition">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="toast-message transform transition-all duration-300 ease-out translate-y-0 opacity-100 bg-white border-l-4 border-amber-500 rounded-xl shadow-2xl p-4 flex items-center gap-3 min-w-[320px] max-w-md" role="alert">
                    <div class="flex-shrink-0 bg-amber-100 rounded-full p-2 text-amber-600">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-gray-900 text-sm">Attention</p>
                        <ul class="text-gray-600 text-sm list-disc pl-4 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-gray-400 hover:text-gray-600 transition">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif
        </div>

        <script>
            // Auto-dismiss toasts after 5 seconds
            document.addEventListener('DOMContentLoaded', () => {
                const toasts = document.querySelectorAll('.toast-message');
                toasts.forEach(toast => {
                    setTimeout(() => {
                        toast.classList.add('opacity-0', 'translate-y-4'); // Fade out animation
                        setTimeout(() => toast.remove(), 300); // Remove from DOM
                    }, 5000);
                });
            });
        </script>

        @yield('content')
        
        @if(!request()->routeIs('home'))
            </div>
        @endif
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 py-12 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center gap-2 mb-4 text-white">
                    <i class="fas fa-car-side text-2xl"></i>
                    <span class="font-bold text-2xl tracking-tight">Rental<span class="text-blue-500">Mobil</span></span>
                </div>
                <p class="text-sm leading-relaxed max-w-xs text-slate-400">
                    Penyedia layanan sewa mobil terpercaya dengan armada terbaru dan harga kompetitif. Perjalanan nyaman Anda dimulai di sini.
                </p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4 uppercase text-sm tracking-wider">Links</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-blue-400 transition">Home</a></li>
                    <li><a href="{{ route('cars.index') }}" class="hover:text-blue-400 transition">Armada</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-blue-400 transition">Login</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4 uppercase text-sm tracking-wider">Contact</h4>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li class="flex items-center gap-2"><i class="fas fa-map-marker-alt w-5"></i> Jakarta, Indonesia</li>
                    <li class="flex items-center gap-2"><i class="fas fa-envelope w-5"></i> info@rentalmobil.com</li>
                    <li class="flex items-center gap-2"><i class="fas fa-phone w-5"></i> +62 812 3456 7890</li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pt-8 border-t border-slate-800 text-center text-xs text-slate-500">
            &copy; 2026 RentalMobil UAS Project. All rights reserved.
        </div>
    </footer>

</body>
</html>
