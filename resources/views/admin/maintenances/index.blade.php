@extends('layouts.admin')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Car Maintenance Log</h1>
    <a href="{{ route('admin.maintenances.create') }}" class="mt-4 sm:mt-0 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-xl shadow-lg transition-all transform hover:scale-105 flex items-center">
        <i class="fas fa-tools mr-2"></i> Log Maintenance
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full whitespace-nowrap">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Car</th>
                    <th class="px-6 py-4">Service Type</th>
                    <th class="px-6 py-4">Cost</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($maintenances as $maintenance)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ \Carbon\Carbon::parse($maintenance->date)->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $maintenance->car->name }}</div>
                        <div class="text-xs text-gray-500">{{ $maintenance->car->license_plate }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-800">{{ $maintenance->type }}</div>
                        <div class="text-xs text-gray-500 truncate w-32" title="{{ $maintenance->description }}">{{ $maintenance->description }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-gray-900">
                        Rp {{ number_format($maintenance->cost, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            {{ $maintenance->status === 'completed' ? 'bg-green-100 text-green-800' : 
                            ($maintenance->status === 'in_progress' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ ucwords(str_replace('_', ' ', $maintenance->status)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center space-x-3">
                            <a href="{{ route('admin.maintenances.edit', $maintenance->id) }}" class="text-gray-400 hover:text-blue-600 transition-colors" title="Edit">
                                <i class="fas fa-edit text-lg"></i>
                            </a>
                            <form action="{{ route('admin.maintenances.destroy', $maintenance->id) }}" method="POST" onsubmit="return confirm('Delete this record?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 transition-colors" title="Delete">
                                    <i class="fas fa-trash-alt text-lg"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        No maintenance records found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $maintenances->links() }}
    </div>
</div>
@endsection
