@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
{{-- Stat Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="card">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                </svg>
            </div>
            <span class="badge bg-orange-50 text-orange-600">Total</span>
        </div>
        <div class="text-3xl font-bold text-gray-900">{{ $tables->count() }}</div>
        <div class="text-sm text-gray-500 mt-1">Tables</div>
    </div>

    <div class="card">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <span class="badge bg-emerald-50 text-emerald-600">Free</span>
        </div>
        <div class="text-3xl font-bold text-emerald-600">{{ $tables->where('state','free')->count() }}</div>
        <div class="text-sm text-gray-500 mt-1">Available Tables</div>
    </div>

    <div class="card">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <span class="badge bg-red-50 text-red-600">Live</span>
        </div>
        <div class="text-3xl font-bold text-red-500">{{ $tables->where('state','occupied')->count() }}</div>
        <div class="text-sm text-gray-500 mt-1">Occupied</div>
    </div>

    <div class="card">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <span class="badge bg-blue-50 text-blue-600">Active</span>
        </div>
        <div class="text-3xl font-bold text-blue-600">{{ $activeOrders }}</div>
        <div class="text-sm text-gray-500 mt-1">Active Orders</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Floor overview --}}
    <div class="lg:col-span-2 card">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-semibold text-gray-900">Floor Overview</h2>
            <a href="{{ route('tables.index') }}" class="text-xs text-orange-500 font-medium hover:text-orange-700 flex items-center gap-1 transition-colors">
                Manage
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-4 sm:grid-cols-5 md:grid-cols-6 gap-2.5">
            @foreach ($tables as $table)
            <a href="{{ route('tables.index') }}#table-{{ $table->id }}"
               class="group p-3 rounded-xl border-2 text-center transition-all duration-150 hover:shadow-md hover:-translate-y-0.5
                {{ $table->state === 'free'
                    ? 'border-emerald-200 bg-emerald-50 hover:border-emerald-400'
                    : ($table->state === 'occupied'
                        ? 'border-red-200 bg-red-50 hover:border-red-400'
                        : ($table->state === 'reserved'
                            ? 'border-amber-200 bg-amber-50 hover:border-amber-400'
                            : 'border-orange-200 bg-orange-50 hover:border-orange-400')) }}">
                <div class="font-bold text-gray-800">{{ $table->number }}</div>
                <div class="text-[10px] text-gray-400 mt-0.5">{{ $table->capacity }}p</div>
                <div class="mt-1.5 h-1 rounded-full
                    {{ $table->state === 'free' ? 'bg-emerald-400' : ($table->state === 'occupied' ? 'bg-red-400' : ($table->state === 'reserved' ? 'bg-amber-400' : 'bg-orange-400')) }}">
                </div>
            </a>
            @endforeach
        </div>

        <div class="flex items-center gap-5 mt-5 pt-4 border-t border-gray-100">
            <div class="flex items-center gap-1.5 text-xs text-gray-500">
                <div class="w-2 h-2 rounded-full bg-emerald-400"></div> Free
            </div>
            <div class="flex items-center gap-1.5 text-xs text-gray-500">
                <div class="w-2 h-2 rounded-full bg-red-400"></div> Occupied
            </div>
            <div class="flex items-center gap-1.5 text-xs text-gray-500">
                <div class="w-2 h-2 rounded-full bg-amber-400"></div> Reserved
            </div>
            <div class="flex items-center gap-1.5 text-xs text-gray-500">
                <div class="w-2 h-2 rounded-full bg-orange-400"></div> Other
            </div>
        </div>
    </div>

    {{-- Notifications --}}
    <div class="card flex flex-col">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-semibold text-gray-900 flex items-center gap-2">
                Notifications
                @if($notifications->count())
                    <span class="inline-flex items-center justify-center w-5 h-5 bg-red-500 text-white rounded-full text-[10px] font-bold">{{ $notifications->count() }}</span>
                @endif
            </h2>
            @if($notifications->count())
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button class="text-xs text-gray-400 hover:text-gray-600 font-medium transition-colors">Clear all</button>
            </form>
            @endif
        </div>

        <div class="space-y-2 flex-1">
            @forelse ($notifications as $n)
            <div class="flex gap-3 p-3 rounded-xl {{ $n->type === 'allergy_alert' ? 'bg-red-50 border border-red-100' : 'bg-gray-50' }}">
                <div class="text-base flex-shrink-0 mt-0.5">
                    {{ $n->type === 'allergy_alert' ? '⚠️' : ($n->type === 'order_ready' ? '🔔' : '📋') }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs text-gray-700 leading-relaxed">{{ $n->message }}</p>
                    <p class="text-[10px] text-gray-400 mt-1">{{ $n->created_at->diffForHumans() }}</p>
                </div>
                <form method="POST" action="{{ route('notifications.read', $n) }}" class="flex-shrink-0">
                    @csrf
                    <button class="text-gray-300 hover:text-gray-500 transition-colors mt-0.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </form>
            </div>
            @empty
            <div class="flex flex-col items-center justify-center py-10 text-center">
                <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500">All caught up!</p>
                <p class="text-xs text-gray-400 mt-0.5">No unread notifications</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
