@extends('layouts.app')
@section('title', 'Receipt — Order #' . $order->id)

@section('content')
<div class="max-w-sm mx-auto space-y-4">

    {{-- Receipt header --}}
    <div class="card text-center">
        <div class="w-14 h-14 bg-gradient-to-br from-orange-400 to-orange-600 rounded-2xl flex items-center justify-center text-white font-bold text-2xl mx-auto mb-3 shadow-md shadow-orange-100">B</div>
        <h2 class="text-xl font-bold text-gray-900">BitePlate</h2>
        <p class="text-sm text-gray-400 mt-1">Smart Restaurant Management System</p>
        <p class="text-xs text-gray-400 mt-0.5">{{ now()->format('D d M Y, H:i') }}</p>
    </div>

    {{-- Order details --}}
    <div class="card">
        {{-- Meta --}}
        <div class="grid grid-cols-2 gap-3 mb-5">
            <div class="bg-gray-50 rounded-xl p-3">
                <div class="text-[10px] text-gray-400 uppercase tracking-wide font-semibold">Order</div>
                <div class="font-bold text-gray-900 mt-0.5">#{{ $order->id }}</div>
            </div>
            <div class="bg-gray-50 rounded-xl p-3">
                <div class="text-[10px] text-gray-400 uppercase tracking-wide font-semibold">Table</div>
                <div class="font-bold text-gray-900 mt-0.5">{{ $order->table->number }}</div>
            </div>
            <div class="bg-gray-50 rounded-xl p-3">
                <div class="text-[10px] text-gray-400 uppercase tracking-wide font-semibold">Guest</div>
                <div class="font-semibold text-gray-800 text-sm mt-0.5">{{ $order->table->customer_name ?? '—' }}</div>
            </div>
            <div class="bg-gray-50 rounded-xl p-3">
                <div class="text-[10px] text-gray-400 uppercase tracking-wide font-semibold">Staff</div>
                <div class="font-semibold text-gray-800 text-sm mt-0.5">{{ $order->staff->name }}</div>
            </div>
        </div>

        {{-- Items --}}
        <div class="border-t border-dashed border-gray-200 pt-4 space-y-2 mb-4">
            @foreach ($order->orderItems as $item)
            <div class="flex justify-between text-sm">
                <span class="text-gray-700">{{ $item->menuItem->name }} <span class="text-gray-400">×{{ $item->quantity }}</span></span>
                <span class="font-medium text-gray-900">£{{ number_format($item->line_total,2) }}</span>
            </div>
            @endforeach
        </div>

        {{-- Totals --}}
        <div class="border-t border-dashed border-gray-200 pt-4 space-y-2">
            <div class="flex justify-between text-sm text-gray-600">
                <span>Subtotal</span>
                <span>£{{ number_format($totals['subtotal'],2) }}</span>
            </div>

            @if ($totals['discount'] > 0)
            <div class="flex justify-between text-sm text-emerald-600">
                <span>Discount <span class="text-xs">({{ $totals['strategy_label'] }})</span></span>
                <span>−£{{ number_format($totals['discount'],2) }}</span>
            </div>
            @endif

            <div class="flex justify-between text-sm text-gray-600">
                <span>VAT (20%)</span>
                <span>£{{ number_format($totals['tax'],2) }}</span>
            </div>

            @if ($tip > 0)
            <div class="flex justify-between text-sm text-gray-600">
                <span>Tip</span>
                <span>£{{ number_format($tip,2) }}</span>
            </div>
            @endif

            <div class="flex justify-between items-center font-bold text-lg text-gray-900 border-t border-gray-200 pt-3 mt-1">
                <span>TOTAL</span>
                <span class="text-orange-500">£{{ number_format($totals['total'] + $tip, 2) }}</span>
            </div>
        </div>

        <div class="mt-3 pt-3 border-t border-gray-100 text-center">
            <span class="text-xs text-gray-400">Strategy: {{ $totals['strategy_label'] }}</span>
        </div>
    </div>

    {{-- Split bill --}}
    @if ($splits)
    <div class="card">
        <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Split Bill
        </h3>
        <div class="space-y-2">
            @foreach ($splits as $i => $share)
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl text-sm">
                <span class="text-gray-600 font-medium">Guest {{ $i + 1 }}</span>
                <span class="font-bold text-gray-900">£{{ number_format($share,2) }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Footer actions --}}
    <div class="card text-center">
        <p class="text-sm text-gray-500 mb-5">Thank you for dining with us!</p>
        <div class="flex gap-3">
            <form method="POST" action="{{ route('tables.clear', $order->table) }}" class="flex-1">
                @csrf
                <button class="btn btn-green w-full justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Clear Table
                </button>
            </form>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary flex-1 justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>
        </div>
    </div>
</div>
@endsection
