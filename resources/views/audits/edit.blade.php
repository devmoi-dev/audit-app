@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <h2 class="text-3xl font-bold mb-6">Edit Audit Record</h2>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('audits.update', $audit) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Audit Number *</label>
                <input type="text" name="audit_number" value="{{ old('audit_number', $audit->audit_number) }}" 
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Department *</label>
                <input type="text" name="department" value="{{ old('department', $audit->department) }}" 
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Auditor Name *</label>
                <input type="text" name="auditor_name" value="{{ old('auditor_name', $audit->auditor_name) }}" 
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Audit Date *</label>
                <input type="date" name="audit_date" value="{{ old('audit_date', $audit->audit_date->format('Y-m-d')) }}" 
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Audit Type *</label>
                <select name="audit_type" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="">Select Type</option>
                    @foreach($auditTypes as $key => $label)
                        <option value="{{ $key }}" {{ old('audit_type', $audit->audit_type) == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Findings *</label>
                <textarea name="findings" rows="4" 
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('findings', $audit->findings) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Recommendations</label>
                <textarea name="recommendations" rows="4" 
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('recommendations', $audit->recommendations) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Status *</label>
                <select name="status" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="pending" {{ old('status', $audit->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="in_progress" {{ old('status', $audit->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ old('status', $audit->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="closed" {{ old('status', $audit->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Severity</label>
                <select name="severity" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select Severity</option>
                    <option value="Low" {{ old('severity', $audit->severity) == 'Low' ? 'selected' : '' }}>Low</option>
                    <option value="Medium" {{ old('severity', $audit->severity) == 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="High" {{ old('severity', $audit->severity) == 'High' ? 'selected' : '' }}>High</option>
                    <option value="Critical" {{ old('severity', $audit->severity) == 'Critical' ? 'selected' : '' }}>Critical</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Follow-up Date</label>
                <input type="date" name="follow_up_date" value="{{ old('follow_up_date', $audit->follow_up_date ? $audit->follow_up_date->format('Y-m-d') : '') }}" 
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex justify-end space-x-4">
                <a href="{{ route('audits.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update Audit</button>
            </div>
        </form>
    </div>
</div>
@endsection
