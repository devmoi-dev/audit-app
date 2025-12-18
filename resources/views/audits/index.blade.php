@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold">Audit Records</h2>
    <a href="{{ route('audits.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        Add New Audit
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Audit #</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Auditor</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($audits as $audit)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap">{{ $audit->audit_number }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ $audit->department }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ $audit->auditor_name }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ $audit->audit_date->format('Y-m-d') }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ $audit->audit_type }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                        @if($audit->status === 'completed') bg-green-100 text-green-800
                        @elseif($audit->status === 'in_progress') bg-yellow-100 text-yellow-800
                        @elseif($audit->status === 'closed') bg-gray-100 text-gray-800
                        @else bg-blue-100 text-blue-800
                        @endif">
                        {{ ucfirst(str_replace('_', ' ', $audit->status)) }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    <a href="{{ route('audits.show', $audit) }}" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                    <a href="{{ route('audits.edit', $audit) }}" class="text-green-600 hover:text-green-900 mr-3">Edit</a>
                    <form action="{{ route('audits.destroy', $audit) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-4 text-center text-gray-500">No audit records found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $audits->links() }}
</div>
@endsection
