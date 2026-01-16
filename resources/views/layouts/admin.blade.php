<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - RentalMobil</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

<div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="w-72 bg-slate-900 text-white flex-shrink-0 hidden md:flex md:flex-col shadow-2xl z-20">
        <!-- Logo -->
        <div class="h-20 flex items-center px-8 border-b border-slate-800 bg-slate-900">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                 <div class="bg-blue-600/20 text-blue-500 p-2 rounded-lg group-hover:bg-blue-600 group-hover:text-white transition-all">
                    <i class="fas fa-car-side text-lg"></i>
                </div>
                <span class="text-xl font-bold tracking-tight text-white">Rental<span class="text-blue-500">Mobil</span></span>
            </a>
        </div>
        
        <!-- Navigation -->
        <nav class="flex-1 px-4 py-8 space-y-1 overflow-y-auto custom-scrollbar">
            <div class="px-4 mb-3">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Overview</p>
            </div>
            
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-chart-pie w-5 h-5 mr-3 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-500' }}"></i>
                Dashboard
            </a>

            <div class="px-4 mt-8 mb-3">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Management</p>
            </div>

            <a href="{{ route('admin.brands.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('admin.brands*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-tags w-5 h-5 mr-3 {{ request()->routeIs('admin.brands*') ? 'text-white' : 'text-slate-500' }}"></i>
                Brands
            </a>

            <a href="{{ route('admin.cars.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('admin.cars*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-car w-5 h-5 mr-3 {{ request()->routeIs('admin.cars*') ? 'text-white' : 'text-slate-500' }}"></i>
                Cars Fleet
            </a>

            <a href="{{ route('admin.maintenances.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('admin.maintenances*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-tools w-5 h-5 mr-3 {{ request()->routeIs('admin.maintenances*') ? 'text-white' : 'text-slate-500' }}"></i>
                Maintenance
            </a>
            
            <a href="{{ route('admin.bookings.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('admin.bookings*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-calendar-check w-5 h-5 mr-3 {{ request()->routeIs('admin.bookings*') ? 'text-white' : 'text-slate-500' }}"></i>
                Bookings
            </a>

            <a href="{{ route('admin.reports.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('admin.reports*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-chart-line w-5 h-5 mr-3 {{ request()->routeIs('admin.reports*') ? 'text-white' : 'text-slate-500' }}"></i>
                Sales Reports
            </a>

            @if(Auth::user()->role === 'superadmin')
                <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('admin.users*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fas fa-users-cog w-5 h-5 mr-3 {{ request()->routeIs('admin.users*') ? 'text-white' : 'text-slate-500' }}"></i>
                    Users
                </a>
            @endif

             <div class="px-4 mt-8 mb-3">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">System</p>
            </div>
            
            <a href="{{ route('home') }}" target="_blank" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white transition-all">
                <i class="fas fa-external-link-alt w-5 h-5 mr-3 text-slate-500"></i>
                View Website
            </a>
            
            <form method="POST" action="{{ route('logout') }}" class="mt-8 px-4">
                @csrf
                <button type="submit" class="w-full flex items-center px-4 py-3 text-sm font-medium rounded-xl text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-all border border-transparent hover:border-red-500/20">
                    <i class="fas fa-sign-out-alt w-5 h-5 mr-3"></i>
                    Sign Out
                </button>
            </form>
        </nav>
        
        <!-- User Profile -->
        <div class="p-4 border-t border-slate-800 bg-slate-900">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-500/20 text-blue-500 flex items-center justify-center font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-bold text-white">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500">Administrator</p>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Mobile Header & Main Content -->
    <div class="flex-1 flex flex-col h-full overflow-hidden bg-slate-50">
        <!-- Mobile Header -->
        <header class="md:hidden bg-white shadow-sm h-16 flex items-center justify-between px-4 z-20">
            <div class="flex items-center gap-2">
                 <div class="bg-blue-600 text-white p-1.5 rounded-lg">
                    <i class="fas fa-car-side"></i>
                </div>
                <span class="text-lg font-bold text-slate-800">RentalMobil</span>
            </div>
            <button class="p-2 rounded-md text-slate-600 hover:bg-slate-100">
                <i class="fas fa-bars"></i>
            </button>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto p-6 md:p-8">
            <div class="max-w-7xl mx-auto">
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 p-4 rounded-xl shadow-sm flex items-center justify-between animate-fade-in-down">
                        <div class="flex items-center">
                            <div class="bg-green-100 p-2 rounded-full mr-3">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <p class="text-green-800 font-medium">{{ session('success') }}</p>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700"><i class="fas fa-times"></i></button>
                    </div>
                @endif
    
                @if($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 p-4 rounded-xl shadow-sm animate-fade-in-down">
                        <div class="flex items-start">
                            <div class="bg-red-100 p-2 rounded-full mr-3 mt-0.5">
                                <i class="fas fa-exclamation-triangle text-red-600"></i>
                            </div>
                            <div>
                                <p class="text-red-800 font-bold mb-1">There were some errors:</p>
                                <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif
    
                @yield('content')
            </div>
        </main>
    </div>
</div>

</body>
</html>
