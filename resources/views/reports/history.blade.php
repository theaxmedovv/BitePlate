@extends('layouts.app')
@section('title', 'Order History Log')

@section('header-actions')
    <a href="{{ route('reports.index') }}" class="btn btn-secondary text-xs">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Reports
    </a>
@endsection

@section('content')
<div class="card">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="font-semibold text-gray-900">Order History Log</h2>
            <p class="text-xs text-gray-400 mt-0.5">Singleton — one global audit record</p>
        </div>
        @if (!$records->isEmpty())
        <span class="badge bg-gray-100 text-gray-600">{{ $records->count() }} records</span>
        @endif
    </div>

    @if ($records->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 text-center">
            <div class="w-14 h-14 bg-gray-100 rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <p class="text-sm font-medium text-gray-500">No records found</p>
            <p class="text-xs text-gray-400 mt-0.5">Completed orders will appear here</p>
        </div>
    @else
    <div class="overflow-x-auto -mx-6">
        <table class="w-full text-sm min-w-[700px]">
            <thead>
                <tr class="text-left bg-gray-50">
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Order</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Table</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Staff</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Strategy</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Subtotal</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Discount</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">VAT</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Total</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach ($records as $rec)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-3 font-semibold text-gray-900">#{{ $rec->order_id }}</td>
                    <td class="px-4 py-3 text-gray-700">{{ $rec->table_number }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $rec->staff_name }}</td>
                    <td class="px-4 py-3">
                        <span class="badge bg-blue-50 text-blue-700">{{ str_replace('_',' ',ucfirst($rec->pricing_strategy)) }}</span>
                    </td>
                    <td class="px-4 py-3 text-right text-gray-700">£{{ number_format($rec->subtotal,2) }}</td>
                    <td class="px-4 py-3 text-right {{ $rec->discount > 0 ? 'text-emerald-600 font-medium' : 'text-gray-400' }}">
                        {{ $rec->discount > 0 ? '−£'.number_format($rec->discount,2) : '—' }}
                    </td>
                    <td class="px-4 py-3 text-right text-gray-500">£{{ number_format($rec->tax,2) }}</td>
                    <td class="px-4 py-3 text-right font-bold text-gray-900">£{{ number_format($rec->total,2) }}</td>
                    <td class="px-4 py-3 text-gray-400 text-xs whitespace-nowrap">{{ $rec->created_at->format('d M Y · H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-gray-50 border-t-2 border-gray-200">
                    <td colspan="7" class="px-6 py-3 text-sm font-semibold text-gray-700 text-right">Grand Total</td>
                    <td class="px-4 py-3 text-right font-bold text-gray-900 text-base">£{{ number_format($records->sum('total'),2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
    @endif
</div>
@endsection
