@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-gray-500 mt-2">Welcome back, {{ Auth::user()->name }}! Here's what's happening today.</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
    <!-- Revenue -->
    <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl p-6 shadow-lg shadow-blue-900/20 text-white relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <i class="fas fa-wallet text-6xl"></i>
        </div>
        <div class="relative z-10">
            <p class="text-blue-100 text-sm font-medium mb-1">Total Revenue</p>
            <h3 class="text-3xl font-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            <div class="mt-4 flex items-center text-xs text-blue-100 bg-white/10 w-fit px-2 py-1 rounded-lg">
                <i class="fas fa-arrow-up mr-1"></i> +12% from last month
            </div>
        </div>
    </div>

    <!-- Bookings -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-slate-500 text-sm font-medium mb-1">Total Bookings</p>
                <h3 class="text-3xl font-bold text-slate-800">{{ $totalBookings }}</h3>
            </div>
            <div class="bg-blue-50 text-blue-600 p-3 rounded-xl">
                 <i class="fas fa-calendar-check text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-xs text-slate-400">
             <span class="text-green-500 font-bold mr-1"><i class="fas fa-arrow-up"></i> 8%</span> vs last month
        </div>
    </div>

    <!-- Cars -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-slate-500 text-sm font-medium mb-1">Fleet Size</p>
                <h3 class="text-3xl font-bold text-slate-800">{{ $totalCars }}</h3>
            </div>
             <div class="bg-purple-50 text-purple-600 p-3 rounded-xl">
                 <i class="fas fa-car text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-xs text-slate-400">
             <span class="text-slate-500 font-medium mr-1">Active</span> Vehicles
        </div>
    </div>

    <!-- Customers -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-slate-500 text-sm font-medium mb-1">Total Customers</p>
                <h3 class="text-3xl font-bold text-slate-800">{{ $totalUsers }}</h3>
            </div>
            <div class="bg-orange-50 text-orange-600 p-3 rounded-xl">
                 <i class="fas fa-users text-xl"></i>
            </div>
        </div>
         <div class="mt-4 flex items-center text-xs text-slate-400">
             <span class="text-green-500 font-bold mr-1"><i class="fas fa-arrow-up"></i> 15%</span> new users
        </div>
    </div>
</div>

<!-- Charts Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Monthly Bookings -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Monthly Bookings</h3>
        <div class="relative h-64">
            <canvas id="bookingsChart"></canvas>
        </div>
    </div>

    <!-- Car Status -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Fleet Status</h3>
        <div class="relative h-64 w-64 mx-auto">
            <canvas id="statusChart"></canvas>
        </div>
    </div>
</div>

<script>
    // Config Chart Defaults
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = '#64748b';

    // Monthly Bookings Chart
    new Chart(document.getElementById("bookingsChart"), {
        type: "line",
        data: {
            labels: {!! json_encode($monthlyBookings->keys()) !!},
            datasets: [{
                label: "Bookings",
                data: {!! json_encode($monthlyBookings->values()) !!},
                fill: true,
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderColor: '#3b82f6',
                borderWidth: 2,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#3b82f6'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    grid: { borderDash: [2, 4], color: '#f1f5f9' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    // Car Status Chart
    new Chart(document.getElementById("statusChart"), {
        type: "doughnut",
        data: {
            labels: {!! json_encode($carStatus->keys()) !!},
            datasets: [{
                data: {!! json_encode($carStatus->values()) !!},
                backgroundColor: [
                    '#10b981', // Available (Green)
                    '#3b82f6', // Rented (Blue)
                    '#ef4444'  // Maintenance (Red)
                ],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, padding: 20 }
                }
            }
        }
    });
</script>
@endsection
