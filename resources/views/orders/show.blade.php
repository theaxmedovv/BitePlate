@extends('layouts.app')
@section('title', 'Order #' . $order->id)

@section('content')
<div class="max-w-2xl mx-auto space-y-5">
    {{-- Order header card --}}
    <div class="card">
        <div class="flex items-start justify-between mb-6">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <h2 class="text-2xl font-bold text-gray-900">Order #{{ $order->id }}</h2>
                    <span class="badge {{ $order->status_badge }} text-xs px-3 py-1">{{ str_replace('_',' ',ucfirst($order->status)) }}</span>
                </div>
                <div class="flex items-center gap-3 text-sm text-gray-500">
                    <span class="flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                        </svg>
                        Table {{ $order->table->number }}
                        @if($order->table->customer_name) — {{ $order->table->customer_name }} @endif
                    </span>
                </div>
                <div class="flex items-center gap-3 text-sm text-gray-500 mt-1">
                    <span class="flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        {{ $order->staff->name }}
                    </span>
                    <span class="text-gray-400 text-xs">{{ $order->created_at->format('D d M Y, H:i') }}</span>
                </div>
            </div>
        </div>

        {{-- Items --}}
        <div class="space-y-2">
            @foreach ($order->orderItems as $item)
            <div class="flex gap-3 p-3.5 rounded-xl bg-gray-50 hover:bg-gray-100 transition-colors">
                <span class="text-xl flex-shrink-0">{{ $item->menuItem->type_icon }}</span>
                <div class="flex-1 min-w-0">
                    <div class="font-medium text-gray-800 text-sm">{{ $item->menuItem->name }}</div>
                    @if($item->customisations)
                        @foreach($item->customisations as $c)
                        <div class="text-xs mt-0.5 {{ $c['type'] === 'allergen_flag' ? 'text-red-500 font-medium' : 'text-gray-500' }}">
                            {{ $c['type'] === 'allergen_flag' ? '⚠' : ($c['type'] === 'topping' ? '+' : '›') }}
                            {{ $c['name'] }}{{ isset($c['price']) && $c['price'] > 0 ? ' (+£'.number_format($c['price'],2).')' : '' }}
                        </div>
                        @endforeach
                    @endif
                </div>
                <div class="text-right flex-shrink-0">
                    <div class="text-xs text-gray-400">×{{ $item->quantity }}</div>
                    <div class="font-semibold text-gray-900 text-sm">£{{ number_format($item->line_total, 2) }}</div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between items-center">
            <span class="text-sm text-gray-600 font-medium">Subtotal <span class="text-gray-400 font-normal">(excl. VAT)</span></span>
            <span class="text-lg font-bold text-gray-900">£{{ number_format($order->calculateRawSubtotal(), 2) }}</span>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex gap-3 flex-wrap">
        @if ($order->status === 'pending')
        <form method="POST" action="{{ route('orders.send-kitchen', $order) }}" class="flex-1">
            @csrf
            <button class="btn btn-primary w-full justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/>
                </svg>
                Send to Kitchen
            </button>
        </form>
        @endif

        @if ($order->status === 'preparing')
        <form method="POST" action="{{ route('orders.mark-ready', $order) }}" class="flex-1">
            @csrf
            <button class="btn btn-green w-full justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Mark as Ready
            </button>
        </form>
        @endif

        @if (in_array($order->status, ['ready','served','sent_to_kitchen','preparing']))
        <a href="{{ route('billing.show', $order) }}" class="btn btn-blue flex-1 justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
            Billing
        </a>
        @endif

        <a href="{{ route('tables.index') }}" class="btn btn-secondary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back
        </a>
    </div>
</div>
@endsection
