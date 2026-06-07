@extends('layouts.app')
@section('title', 'Table Management')

@section('header-actions')
<div class="flex items-center gap-3 text-xs text-gray-500">
    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400 inline-block"></span>Free: {{ $tables->where('state','free')->count() }}</span>
    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-red-400 inline-block"></span>Occupied: {{ $tables->where('state','occupied')->count() }}</span>
    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-400 inline-block"></span>Reserved: {{ $tables->where('state','reserved')->count() }}</span>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach ($tables as $table)
    @php
        $stateColor = match($table->state) {
            'free', 'cleared' => 'border-emerald-200',
            'occupied'        => 'border-red-200',
            'reserved'        => 'border-amber-200',
            'awaiting_bill'   => 'border-blue-200',
            default           => 'border-gray-200',
        };
        $stateBar = match($table->state) {
            'free', 'cleared' => 'bg-emerald-400',
            'occupied'        => 'bg-red-400',
            'reserved'        => 'bg-amber-400',
            'awaiting_bill'   => 'bg-blue-400',
            default           => 'bg-gray-300',
        };
    @endphp

    <div class="bg-white rounded-2xl border-2 {{ $stateColor }} shadow-sm overflow-hidden" id="table-{{ $table->id }}">
        {{-- Color top bar --}}
        <div class="h-1.5 {{ $stateBar }}"></div>

        <div class="p-5">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xl font-bold text-gray-900">Table {{ $table->number }}</span>
                    </div>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $table->capacity }} guests max</p>
                </div>
                <span class="badge {{ $table->state_badge }}">{{ $table->state_label }}</span>
            </div>

            @if ($table->customer_name)
            <div class="flex items-center gap-2 mb-3 py-2 px-3 bg-gray-50 rounded-xl">
                <svg class="w-3.5 h-3.5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span class="text-sm font-medium text-gray-700">{{ $table->customer_name }}</span>
            </div>
            @endif

            @php $active = $table->activeOrder(); @endphp
            @if ($active)
            <div class="mb-4 p-3 bg-gray-50 rounded-xl flex items-center justify-between">
                <span class="text-xs text-gray-500">Active Order</span>
                <div class="flex items-center gap-1.5">
                    <span class="text-xs font-semibold text-gray-800">#{{ $active->id }}</span>
                    <span class="badge {{ $active->status_badge }}">{{ str_replace('_', ' ', $active->status) }}</span>
                </div>
            </div>
            @endif

            {{-- Actions --}}
            <div class="space-y-2">
                @if (in_array($table->state, ['free', 'cleared']))
                    <button onclick="document.getElementById('seat-modal-{{ $table->id }}').classList.remove('hidden')"
                        class="btn btn-primary w-full justify-center text-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                        Seat Customer
                    </button>
                    <form method="POST" action="{{ route('tables.reserve', $table) }}" class="flex gap-2">
                        @csrf
                        <input type="text" name="customer_name" placeholder="Reserve for name..." class="form-input flex-1 text-xs py-1.5">
                        <button class="btn btn-secondary text-xs whitespace-nowrap">Reserve</button>
                    </form>
                @endif

                @if ($table->state === 'reserved')
                    <button onclick="document.getElementById('seat-modal-{{ $table->id }}').classList.remove('hidden')"
                        class="btn btn-green w-full justify-center text-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Check In Guest
                    </button>
                    <form method="POST" action="{{ route('tables.clear', $table) }}">
                        @csrf
                        <button class="btn btn-secondary w-full justify-center text-xs">Cancel Reservation</button>
                    </form>
                @endif

                @if ($table->state === 'occupied')
                    <div class="flex gap-2">
                        @if ($active)
                            <a href="{{ route('orders.show', $active) }}" class="btn btn-blue flex-1 justify-center text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                View Order
                            </a>
                            @if ($active->status === 'pending')
                            <a href="{{ route('orders.create', $table) }}" class="btn btn-secondary text-xs">+ Add</a>
                            @endif
                        @else
                            <a href="{{ route('orders.create', $table) }}" class="btn btn-primary flex-1 justify-center text-xs">+ New Order</a>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('tables.request-bill', $table) }}">
                        @csrf
                        <button class="btn btn-green w-full justify-center text-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                            Request Bill
                        </button>
                    </form>
                @endif

                @if ($table->state === 'awaiting_bill' && $active)
                    <a href="{{ route('billing.show', $active) }}" class="btn btn-primary w-full justify-center text-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        Generate Bill
                    </a>
                @endif

                @if (in_array($table->state, ['occupied','awaiting_bill','cleared']))
                    <form method="POST" action="{{ route('tables.clear', $table) }}">
                        @csrf
                        <button class="btn btn-danger w-full justify-center text-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Clear Table
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Seat modal --}}
    <div id="seat-modal-{{ $table->id }}" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl p-6 w-full max-w-sm shadow-2xl">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-semibold text-gray-900">Seat Guest — Table {{ $table->number }}</h3>
                <button type="button" onclick="document.getElementById('seat-modal-{{ $table->id }}').classList.add('hidden')"
                    class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form method="POST" action="{{ route('tables.seat', $table) }}">
                @csrf
                <label class="form-label">Guest Name</label>
                <input type="text" name="customer_name" class="form-input mb-4" placeholder="e.g. John Smith" required autofocus>
                <div class="flex gap-2">
                    <button class="btn btn-primary flex-1 justify-center">Confirm Seat</button>
                    <button type="button" onclick="document.getElementById('seat-modal-{{ $table->id }}').classList.add('hidden')"
                        class="btn btn-secondary flex-1 justify-center">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection
