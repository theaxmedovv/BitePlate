@extends('layouts.app')
@section('title', 'Billing — Order #' . $order->id)

@section('content')
<div class="max-w-xl mx-auto space-y-5">

    {{-- Order summary --}}
    <div class="card">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="font-bold text-gray-900 text-lg">Order #{{ $order->id }}</h2>
                <p class="text-sm text-gray-500 mt-0.5">Table {{ $order->table->number }}
                    @if($order->table->customer_name) · {{ $order->table->customer_name }} @endif
                    · {{ $order->staff->name }}
                </p>
            </div>
            <span class="badge {{ $order->status_badge }}">{{ str_replace('_',' ',ucfirst($order->status)) }}</span>
        </div>

        <div class="space-y-2 mb-4">
            @foreach ($order->orderItems as $item)
            <div class="flex items-start justify-between py-2 border-b border-gray-50 last:border-0">
                <div class="flex items-start gap-2">
                    <span class="text-base flex-shrink-0">{{ $item->menuItem->type_icon }}</span>
                    <div>
                        <span class="text-sm text-gray-800">{{ $item->menuItem->name }} ×{{ $item->quantity }}</span>
                        @foreach($item->customisations ?? [] as $c)
                        <div class="text-xs {{ $c['type']==='allergen_flag'?'text-red-500':'text-gray-400' }}">
                            ({{ $c['name'] }})
                        </div>
                        @endforeach
                    </div>
                </div>
                <span class="font-medium text-gray-800 text-sm flex-shrink-0">£{{ number_format($item->line_total, 2) }}</span>
            </div>
            @endforeach
        </div>

        <div class="pt-3 flex justify-between items-center">
            <span class="text-sm font-semibold text-gray-700">Subtotal</span>
            <span class="font-bold text-gray-900">£{{ number_format($order->calculateRawSubtotal(),2) }}</span>
        </div>
    </div>

    {{-- Billing strategy form --}}
    <div class="card">
        <div class="mb-5">
            <h2 class="font-semibold text-gray-900">Generate Bill</h2>
            <p class="text-xs text-gray-400 mt-1">Select a pricing strategy — the algorithm swaps at runtime without changing the billing code.</p>
        </div>

        <form method="POST" action="{{ route('billing.generate', $order) }}" class="space-y-4">
            @csrf
            <div>
                <label class="form-label">Pricing Strategy</label>
                <select name="pricing_strategy" class="form-input" required>
                    @foreach ($strategies as $slug => $label)
                    <option value="{{ $slug }}" {{ $order->pricing_strategy === $slug ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Tip (%)</label>
                    <input type="number" name="tip_percent" class="form-input" min="0" max="100" step="1" placeholder="0">
                </div>
                <div>
                    <label class="form-label">Split between</label>
                    <div class="relative">
                        <input type="number" name="split_guests" class="form-input pr-16" min="1" max="20" placeholder="1">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 pointer-events-none">guests</span>
                    </div>
                </div>
            </div>

            <button class="btn btn-primary w-full justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                Generate Bill
            </button>
        </form>
    </div>
</div>
@endsection
