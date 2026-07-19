@extends('layouts.app')

@section('title', 'Admin Dashboard - Reports')

@section('content')
    <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-200">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Pending Reports</h1>

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-sm text-gray-700">
                        <th class="p-4 font-bold">Reporter</th>
                        <th class="p-4 font-bold">Type</th>
                        <th class="p-4 font-bold">Reason</th>
                        <th class="p-4 font-bold">Content Preview</th>
                        <th class="p-4 font-bold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="p-4 text-sm font-medium text-gray-900">{{ $report->reporter->name ?? 'Unknown' }}</td>
                            <td class="p-4 text-sm text-gray-600">
                                @if(class_basename($report->reportable_type) === 'Question')
                                    <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded-md text-xs font-bold">Question</span>
                                @else
                                    <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded-md text-xs font-bold">Answer</span>
                                @endif
                            </td>
                            <td class="p-4 text-sm text-gray-900 font-medium">{{ $report->reason }}</td>
                            <td class="p-4 text-sm text-gray-600 max-w-xs truncate">
                                @if($report->reportable)
                                    @if(class_basename($report->reportable_type) === 'Question')
                                        <strong>{{ $report->reportable->title }}</strong><br>
                                    @endif
                                    {{ Str::limit($report->reportable->body, 50) }}
                                @else
                                    <span class="text-gray-400 italic">Content already deleted.</span>
                                @endif
                            </td>
                            <td class="p-4 flex gap-2">
                                <form action="{{ route('admin.reports.dismiss', $report) }}" method="POST" onsubmit="return confirm('Dismiss this report?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-gray-200 text-gray-700 hover:bg-gray-300 px-3 py-1.5 rounded-md text-xs font-bold transition-colors">Dismiss</button>
                                </form>
                                <form action="{{ route('admin.reports.resolve', $report) }}" method="POST" onsubmit="return confirm('Delete this content and resolve the report?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white hover:bg-red-600 px-3 py-1.5 rounded-md text-xs font-bold transition-colors">Delete Content</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-500">
                                No pending reports. Good job!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $reports->links() }}
        </div>
    </div>
@endsection
