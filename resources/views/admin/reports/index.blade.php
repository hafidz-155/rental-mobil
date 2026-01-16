@extends('layouts.admin')

@section('content')
<div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Sales Reports</h1>
        <p class="text-gray-500 text-sm mt-1">View and export your sales data.</p>
    </div>
    
    <div class="mt-4 md:mt-0 flex gap-2">
        <button onclick="window.print()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition flex items-center">
            <i class="fas fa-print mr-2"></i> Print / PDF
        </button>
        <a href="{{ route('admin.reports.export', request()->all()) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow-sm transition flex items-center">
            <i class="fas fa-file-csv mr-2"></i> Export CSV
        </a>
    </div>
</div>

<!-- Date Filter -->
<div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
    <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-col md:flex-row items-end gap-4">
        <div>
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Start Date</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">End Date</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition font-medium">
            Filter Data
        </button>
        @if(request('start_date') || request('end_date'))
            <a href="{{ route('admin.reports.index') }}" class="text-gray-500 hover:text-gray-700 px-4 py-2">Clear</a>
        @endif
    </form>
</div>

<!-- Summary Card -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-gradient-to-br from-green-600 to-emerald-600 rounded-2xl p-6 text-white shadow-lg">
        <p class="text-green-100 text-sm font-medium mb-1">Total Sales in Range</p>
        <h3 class="text-3xl font-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
        <p class="text-xs text-green-100 mt-2 bg-white/10 w-fit px-2 py-1 rounded">{{ $bookings->count() }} Transactions</p>
    </div>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full whitespace-nowrap">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Booking ID</th>
                    <th class="px-6 py-4">Customer</th>
                    <th class="px-6 py-4">Vehicle</th>
                    <th class="px-6 py-4">Amount</th>
                    <th class="px-6 py-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($bookings as $booking)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">#{{ $booking->id }}</td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900 font-medium">{{ $booking->user->name }}</div>
                        <div class="text-xs text-gray-500">{{ $booking->user->email }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->car->name }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-gray-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        No records found for this period.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    @media print {
        aside, header, button, form, a[href*='export'] { display: none !important; }
        body { background: white; }
        .shadow-sm, .shadow-lg { box-shadow: none !important; border: 1px solid #ddd; }
        th, td { border: 1px solid #eee; }
    }
</style>
@endsection
